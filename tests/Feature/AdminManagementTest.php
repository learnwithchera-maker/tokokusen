<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\StandardSize;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\WoodType;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_categories_products_with_image_upload_and_stock(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@nurjaya.test')->firstOrFail();

        $this->actingAs($admin);

        // Create category
        $this->post(route('admin.catalog.categories.store'), [
            'name' => 'Pintu Garasi',
            'description' => 'Kusen pintu garasi kayu lebar',
        ])->assertRedirect();

        $category = Category::query()->where('name', 'Pintu Garasi')->firstOrFail();
        $wood = WoodType::query()->firstOrFail();

        // Create product with uploaded image
        $image = UploadedFile::fake()->image('garasi.png', 600, 400);
        $this->post(route('admin.catalog.products.store'), [
            'category_id' => $category->id,
            'wood_type_id' => $wood->id,
            'name' => 'Kusen Garasi Lipat',
            'description' => 'Kusen kokoh untuk garasi rumah.',
            'default_height_cm' => 230,
            'default_width_cm' => 240,
            'stock' => 7,
            'min_stock_threshold' => 2,
            'image' => $image,
            'is_active' => '1',
        ])->assertRedirect();

        $product = Product::query()->where('name', 'Kusen Garasi Lipat')->firstOrFail();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);

        // Update product and uncheck is_active
        $this->put(route('admin.catalog.products.update', $product), [
            'category_id' => $category->id,
            'wood_type_id' => $wood->id,
            'name' => 'Kusen Garasi Lipat Baru',
            'default_height_cm' => 230,
            'default_width_cm' => 240,
            'stock' => 15,
            'min_stock_threshold' => 2,
            'is_active' => '0',
        ])->assertRedirect();

        $product->refresh();
        $this->assertSame('Kusen Garasi Lipat Baru', $product->name);
        $this->assertSame(15, $product->stock);
        $this->assertFalse($product->is_active);

        // Adjust stock quickly
        $this->patch(route('admin.catalog.products.adjustStock', $product), [
            'stock' => 4,
        ])->assertRedirect();
        $this->assertSame(4, $product->fresh()->stock);

        // Delete product cleans up file
        $imagePath = $product->image_path;
        $this->delete(route('admin.catalog.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_can_manage_wood_types_and_financial_reports(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@nurjaya.test')->firstOrFail();

        $this->actingAs($admin);

        // Store & toggle wood type
        $this->post(route('admin.woods.store'), [
            'name' => 'Bengkirai',
            'price_per_m2' => 420000,
            'color_hex' => '#9A5B25',
        ])->assertRedirect();

        $wood = WoodType::query()->where('name', 'Bengkirai')->firstOrFail();
        $this->patch(route('admin.woods.toggle', $wood))->assertRedirect();
        $this->assertFalse($wood->fresh()->is_active);

        // Store manual financial expense
        $this->post(route('admin.finance.store'), [
            'type' => 'pengeluaran',
            'category' => 'Upah Pekerja Borongan',
            'description' => 'Upah lembur tukang proyek Subang',
            'amount' => 350000,
            'transaction_date' => now()->toDateString(),
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->assertDatabaseHas('financial_transactions', [
            'category' => 'Upah Pekerja Borongan',
            'amount' => 350000,
        ]);

        // Export CSV report
        $exportResponse = $this->get(route('admin.finance.export'));
        $exportResponse->assertOk();
        $exportResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_manage_standard_sizes_settings_customers_and_notifications(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@nurjaya.test')->firstOrFail();
        $customer = User::query()->where('email', 'nasyid@nurjaya.test')->firstOrFail();

        $this->actingAs($admin);

        // Standard size CRUD
        $this->post(route('admin.sizes.store'), [
            'name' => 'Pintu Double Ruang Tamu',
            'height_cm' => 220,
            'width_cm' => 140,
            'notes' => 'Dua daun simetris',
        ])->assertRedirect();

        $size = StandardSize::query()->where('name', 'Pintu Double Ruang Tamu')->firstOrFail();
        $this->put(route('admin.sizes.update', $size), [
            'name' => 'Pintu Double Diperbarui',
            'height_cm' => 225,
            'width_cm' => 150,
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertSame(225, $size->fresh()->height_cm);

        $this->delete(route('admin.sizes.destroy', $size))->assertRedirect();
        $this->assertDatabaseMissing('standard_sizes', ['id' => $size->id]);

        // Customer directory search
        $this->get(route('admin.customers.index', ['cari' => 'Nasyid']))
            ->assertOk()
            ->assertSee('Nasyid')
            ->assertSee('0812-3456-7890');

        // Shop settings update
        $this->put(route('admin.settings.update'), [
            'shop_name' => 'PD. Nur Jaya Subang',
            'whatsapp_number' => '0812-0000-1111',
            'address' => 'Subang, Jawa Barat',
            'bank_name' => 'Bank BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'PD. Nur Jaya',
            'default_dp_percentage' => 50,
            'normal_lead_days' => 6,
            'rush_threshold_days' => 2,
        ])->assertRedirect();

        $this->assertSame('PD. Nur Jaya Subang', ShopSetting::current()->shop_name);

        // Admin order DP reject & insufficient stock guard
        $dpOrder = Order::query()->where('order_code', 'KSN-261112-H4WQ8')->firstOrFail();
        $this->post(route('admin.orders.verifyDp', $dpOrder), [
            'action' => 'reject',
            'notes' => 'Foto buram, mohon foto ulang.',
        ])->assertRedirect();
        $this->assertSame(Order::STATUS_MENUNGGU_DP, $dpOrder->fresh()->status);

        // Customer mark all notifications read
        $this->actingAs($customer)
            ->post(route('notifications.readAll'))
            ->assertRedirect();
        $this->assertSame(
            0,
            UserNotification::query()
                ->where('user_id', $customer->id)
                ->where('is_read', false)
                ->count()
        );
    }

    public function test_seeded_product_images_and_vite_manifest_exist(): void
    {
        $this->assertFileExists(public_path('build/manifest.json'));
        foreach ([
            'products/kusen-pintu-minimalis.png',
            'products/kusen-jendela-klasik.png',
            'products/kusen-pintu-ukir.png',
            'products/kusen-jendela-modern.png',
        ] as $asset) {
            $this->assertTrue(Storage::disk('public')->exists($asset), "Missing seeded image: {$asset}");
        }
    }
}
