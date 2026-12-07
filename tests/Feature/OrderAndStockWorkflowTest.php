<?php

namespace Tests\Feature;

use App\Models\FinancialTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\WoodType;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderAndStockWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_template_order_workflow_decrements_stock_records_dp_and_settlement(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::query()->where('email', 'nasyid@nurjaya.test')->firstOrFail();
        $admin = User::query()->where('email', 'admin@nurjaya.test')->firstOrFail();
        $product = Product::query()->where('slug', 'kusen-pintu-minimalis')->firstOrFail();
        $jati = WoodType::query()->where('slug', 'jati')->firstOrFail();

        $initialStock = $product->stock;

        // 1. Customer places template order (210 x 90 cm = 1.89 m2, 2 units @ Rp 450.000/m2 = Rp 1.701.000)
        $response = $this->actingAs($customer)->post('/pesan-kusen', [
            'design_source' => 'template',
            'product_id' => $product->id,
            'wood_type_id' => $jati->id,
            'height_cm' => 210,
            'width_cm' => 90,
            'quantity' => 2,
            'deadline_date' => now()->addDays(6)->toDateString(),
            'customer_name' => 'Nasyid',
            'customer_whatsapp' => '0812-3456-7890',
        ]);

        $response->assertRedirect('/pesanan-saya');
        $response->assertSessionHas('whatsapp_url');

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertSame(1701000, $order->total_price);
        $this->assertSame(850500, $order->dp_amount);
        $this->assertFalse($order->stock_deducted);
        $this->assertSame($initialStock, $product->fresh()->stock);

        // 2. Admin accepts order -> stock decrements automatically
        $this->actingAs($admin)
            ->post(route('admin.orders.accept', $order))
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::STATUS_MENUNGGU_DP, $order->status);
        $this->assertTrue($order->stock_deducted);
        $this->assertSame($initialStock - 2, $product->fresh()->stock);

        // 3. Customer uploads DP proof
        $proofFile = UploadedFile::fake()->image('bukti-dp.jpg');
        $this->actingAs($customer)
            ->post(route('orders.uploadDp', $order), [
                'dp_proof' => $proofFile,
                'dp_paid_amount' => 850500,
            ])
            ->assertRedirect('/pesanan-saya');

        $order->refresh();
        $this->assertSame(Order::STATUS_VERIFIKASI_DP, $order->status);
        Storage::disk('public')->assertExists($order->dp_proof_path);

        // 4. Admin verifies DP -> moves to dikerjakan & records DP income
        $this->actingAs($admin)
            ->post(route('admin.orders.verifyDp', $order), [
                'action' => 'approve',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::STATUS_DIKERJAKAN, $order->status);
        $this->assertNotNull($order->dp_verified_at);
        $this->assertDatabaseHas('financial_transactions', [
            'order_id' => $order->id,
            'type' => 'pemasukan',
            'category' => 'DP Pesanan',
            'amount' => 850500,
        ]);

        // 5. Admin completes order -> records remaining settlement income
        $this->actingAs($admin)
            ->post(route('admin.orders.updateStatus', $order), [
                'status' => Order::STATUS_SELESAI,
                'worker_note' => 'Pak Ujang',
                'record_settlement' => '1',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(Order::STATUS_SELESAI, $order->status);
        $this->assertSame(1701000, (int) FinancialTransaction::query()->where('order_id', $order->id)->sum('amount'));

        $this->get('/cek-status?kode='.$order->order_code)
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Selesai');
    }

    public function test_custom_design_rush_order_stores_file_and_rejection_restores_stock(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@nurjaya.test')->firstOrFail();
        $mahoni = WoodType::query()->where('slug', 'mahoni')->firstOrFail();
        $product = Product::query()->where('slug', 'kusen-pintu-ukir')->firstOrFail();
        $initialStock = $product->stock;

        // Custom design rush order (1 day deadline) as guest
        $customFile = UploadedFile::fake()->image('sketsa-kusen.png');
        $this->post('/pesan-kusen', [
            'design_source' => 'custom',
            'custom_design' => $customFile,
            'wood_type_id' => $mahoni->id,
            'height_cm' => 200,
            'width_cm' => 85,
            'quantity' => 1,
            'deadline_date' => now()->addDay()->toDateString(),
            'customer_name' => 'Pak Dedi',
            'customer_whatsapp' => '0812-1111-2222',
        ])->assertRedirect();

        $customOrder = Order::query()->where('customer_name', 'Pak Dedi')->firstOrFail();
        $this->assertTrue($customOrder->is_rush_order);
        Storage::disk('public')->assertExists($customOrder->custom_design_path);

        // Accepting then rejecting a template order restores stock
        $templateOrder = Order::query()->where('order_code', 'KSN-261115-7K3MP')->firstOrFail();
        $pintuMinimalis = $templateOrder->product;
        $stockBefore = $pintuMinimalis->stock;

        $this->actingAs($admin)->post(route('admin.orders.accept', $templateOrder));
        $this->assertSame($stockBefore - $templateOrder->quantity, $pintuMinimalis->fresh()->stock);

        $this->actingAs($admin)->post(route('admin.orders.reject', $templateOrder), [
            'rejection_reason' => 'Jadwal bengkel penuh.',
        ]);

        $this->assertSame($stockBefore, $pintuMinimalis->fresh()->stock);
        $this->assertSame(Order::STATUS_DITOLAK, $templateOrder->fresh()->status);
    }
}
