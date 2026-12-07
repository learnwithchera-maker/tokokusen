<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display and filter customer orders for confirmation, DP verification, and status updates.
     */
    public function index(Request $request): View
    {
        $filter = (string) $request->query('status', 'semua');

        $counts = [
            'semua' => Order::query()->count(),
            'perlu_konfirmasi' => Order::query()->where('status', Order::STATUS_MENUNGGU_KONFIRMASI)->count(),
            'verifikasi_dp' => Order::query()->whereIn('status', [Order::STATUS_MENUNGGU_DP, Order::STATUS_VERIFIKASI_DP])->count(),
            'dikerjakan' => Order::query()->whereIn('status', [Order::STATUS_DIKERJAKAN, Order::STATUS_FINISHING])->count(),
            'siap_kirim' => Order::query()->whereIn('status', [Order::STATUS_SIAP_KIRIM, Order::STATUS_SELESAI])->count(),
            'ditolak' => Order::query()->where('status', Order::STATUS_DITOLAK)->count(),
        ];

        $orders = Order::query()
            ->with(['product', 'woodType', 'user'])
            ->when($filter === 'perlu_konfirmasi', fn ($q) => $q->where('status', Order::STATUS_MENUNGGU_KONFIRMASI))
            ->when($filter === 'verifikasi_dp', fn ($q) => $q->whereIn('status', [Order::STATUS_MENUNGGU_DP, Order::STATUS_VERIFIKASI_DP]))
            ->when($filter === 'dikerjakan', fn ($q) => $q->whereIn('status', [Order::STATUS_DIKERJAKAN, Order::STATUS_FINISHING]))
            ->when($filter === 'siap_kirim', fn ($q) => $q->whereIn('status', [Order::STATUS_SIAP_KIRIM, Order::STATUS_SELESAI]))
            ->when($filter === 'ditolak', fn ($q) => $q->where('status', Order::STATUS_DITOLAK))
            ->latest()
            ->get();

        return view('admin.pesanan', [
            'orders' => $orders,
            'filter' => $filter,
            'counts' => $counts,
            'settings' => ShopSetting::current(),
        ]);
    }

    /**
     * Confirm an incoming order, automatically decrement template stock, and generate WhatsApp notification.
     */
    public function accept(Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_MENUNGGU_KONFIRMASI) {
            return back()->with('warning', "Pesanan {$order->order_code} sudah diproses sebelumnya.");
        }

        $settings = ShopSetting::current();

        try {
            DB::transaction(function () use ($order): void {
                if ($order->design_source === 'template' && ! $order->stock_deducted && $order->product_id) {
                    $product = Product::query()->lockForUpdate()->find($order->product_id);
                    if ($product !== null) {
                        if ($product->stock < $order->quantity) {
                            throw new \RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$product->stock} unit, dipesan {$order->quantity} unit).");
                        }

                        $product->decrement('stock', $order->quantity);
                        $order->stock_deducted = true;
                    }
                }

                $order->status = Order::STATUS_MENUNGGU_DP;
                $order->confirmed_at = now();
                $order->save();

                OrderStatusLog::query()->create([
                    'order_id' => $order->id,
                    'status' => Order::STATUS_MENUNGGU_DP,
                    'title' => 'Pesanan Dikonfirmasi Toko',
                    'description' => $order->stock_deducted
                        ? 'Pesanan disetujui admin & stok desain template berkurang otomatis. Menunggu transfer DP.'
                        : 'Pesanan disetujui admin. Menunggu transfer DP dari pelanggan.',
                    'changed_by' => Auth::id(),
                ]);

                if ($order->user_id) {
                    UserNotification::query()->create([
                        'user_id' => $order->user_id,
                        'target_role' => 'pelanggan',
                        'order_id' => $order->id,
                        'title' => "Pesanan {$order->order_code} Diterima",
                        'message' => 'Pesanan Anda telah dikonfirmasi toko. Silakan lakukan pembayaran DP '.$order->formatted_dp.' dan unggah bukti transfer.',
                        'is_read' => false,
                    ]);
                }
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $waMessage = "Halo {$order->customer_name}, pesanan kusen Anda di {$settings->shop_name} telah *DITERIMA*.\n"
            ."Kode Pesanan: {$order->order_code}\n"
            ."Item: {$order->design_title} ({$order->quantity} unit)\n"
            ."Total Estimasi: {$order->formatted_total}\n"
            ."DP ({$settings->default_dp_percentage}%): {$order->formatted_dp}\n\n"
            ."Silakan transfer DP ke {$settings->bank_name} {$settings->bank_account_number} a.n. {$settings->bank_account_holder}, lalu unggah bukti di menu Pesanan Saya.";

        return back()
            ->with('success', "Pesanan {$order->order_code} berhasil dikonfirmasi".($order->stock_deducted ? ' dan stok produk otomatis berkurang.' : '.'))
            ->with('whatsapp_url', $order->customerWhatsAppUrl($waMessage))
            ->with('whatsapp_label', 'Kirim Notifikasi Terima & Info DP ke WA');
    }

    /**
     * Reject an order, restore template stock if already deducted, and prepare WhatsApp message.
     */
    public function reject(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan pesanan wajib diisi.',
        ]);

        $settings = ShopSetting::current();

        DB::transaction(function () use ($order, $validated): void {
            if ($order->stock_deducted && $order->product_id) {
                $product = Product::query()->lockForUpdate()->find($order->product_id);
                if ($product !== null) {
                    $product->increment('stock', $order->quantity);
                }
                $order->stock_deducted = false;
            }

            $order->status = Order::STATUS_DITOLAK;
            $order->rejection_reason = $validated['rejection_reason'];
            $order->save();

            OrderStatusLog::query()->create([
                'order_id' => $order->id,
                'status' => Order::STATUS_DITOLAK,
                'title' => 'Pesanan Ditolak',
                'description' => 'Alasan: '.$validated['rejection_reason'],
                'changed_by' => Auth::id(),
            ]);

            if ($order->user_id) {
                UserNotification::query()->create([
                    'user_id' => $order->user_id,
                    'target_role' => 'pelanggan',
                    'order_id' => $order->id,
                    'title' => "Pesanan {$order->order_code} Ditolak",
                    'message' => 'Mohon maaf, pesanan belum dapat diproses: '.$validated['rejection_reason'],
                    'is_read' => false,
                ]);
            }
        });

        $waMessage = "Halo {$order->customer_name}, mohon maaf pesanan kusen {$order->order_code} di {$settings->shop_name} belum dapat kami proses.\n"
            ."Alasan: {$validated['rejection_reason']}\n"
            .'Silakan hubungi kami jika ingin menyesuaikan ukuran atau tenggat waktu pengerjaan.';

        return back()
            ->with('success', "Pesanan {$order->order_code} telah ditolak.")
            ->with('whatsapp_url', $order->customerWhatsAppUrl($waMessage))
            ->with('whatsapp_label', 'Kirim Notifikasi Penolakan ke WA');
    }

    /**
     * Verify or reject uploaded down payment proof and record income automatically.
     */
    public function verifyDp(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $settings = ShopSetting::current();

        if ($validated['action'] === 'reject') {
            DB::transaction(function () use ($order, $validated): void {
                $order->update([
                    'status' => Order::STATUS_MENUNGGU_DP,
                ]);

                OrderStatusLog::query()->create([
                    'order_id' => $order->id,
                    'status' => Order::STATUS_MENUNGGU_DP,
                    'title' => 'Bukti DP Ditolak Admin',
                    'description' => $validated['notes'] ?: 'Mohon unggah ulang bukti transfer DP yang jelas dan sesuai nominal.',
                    'changed_by' => Auth::id(),
                ]);

                if ($order->user_id) {
                    UserNotification::query()->create([
                        'user_id' => $order->user_id,
                        'target_role' => 'pelanggan',
                        'order_id' => $order->id,
                        'title' => "Bukti DP {$order->order_code} Perlu Diperbaiki",
                        'message' => $validated['notes'] ?: 'Bukti DP belum terbaca atau tidak sesuai. Silakan unggah ulang.',
                        'is_read' => false,
                    ]);
                }
            });

            return back()->with('warning', "Bukti DP {$order->order_code} dikembalikan ke pelanggan untuk diunggah ulang.");
        }

        $dpNominal = (int) ($order->dp_paid_amount ?: $order->dp_amount);

        DB::transaction(function () use ($order, $dpNominal): void {
            $order->update([
                'dp_paid_amount' => $dpNominal,
                'dp_verified_at' => now(),
                'status' => Order::STATUS_DIKERJAKAN,
            ]);

            OrderStatusLog::query()->create([
                'order_id' => $order->id,
                'status' => Order::STATUS_DIKERJAKAN,
                'title' => 'Pembayaran DP Terverifikasi',
                'description' => 'DP '.Order::formatRupiah($dpNominal).' diterima. Pesanan masuk tahap pemotongan & perakitan kayu.',
                'changed_by' => Auth::id(),
            ]);

            $alreadyRecorded = FinancialTransaction::query()
                ->where('order_id', $order->id)
                ->where('category', 'DP Pesanan')
                ->exists();

            if (! $alreadyRecorded) {
                FinancialTransaction::query()->create([
                    'transaction_code' => FinancialTransaction::generateTransactionCode(),
                    'order_id' => $order->id,
                    'type' => 'pemasukan',
                    'category' => 'DP Pesanan',
                    'description' => "DP Pesanan {$order->order_code} ({$order->customer_name})",
                    'amount' => $dpNominal,
                    'transaction_date' => now()->toDateString(),
                    'payment_method' => 'transfer',
                    'created_by' => Auth::id(),
                ]);
            }

            if ($order->user_id) {
                UserNotification::query()->create([
                    'user_id' => $order->user_id,
                    'target_role' => 'pelanggan',
                    'order_id' => $order->id,
                    'title' => "DP {$order->order_code} Terverifikasi",
                    'message' => 'Pembayaran DP telah kami terima. Pesanan kusen Anda mulai dikerjakan oleh tim bengkel.',
                    'is_read' => false,
                ]);
            }
        });

        $waMessage = "Halo {$order->customer_name}, pembayaran DP sebesar ".Order::formatRupiah($dpNominal)." untuk pesanan {$order->order_code} telah kami *VERIFIKASI*.\n"
            ."Saat ini kusen Anda sedang mulai dikerjakan oleh tim {$settings->shop_name}.";

        return back()
            ->with('success', "DP pesanan {$order->order_code} terverifikasi dan otomatis tercatat di Laporan Keuangan.")
            ->with('whatsapp_url', $order->customerWhatsAppUrl($waMessage))
            ->with('whatsapp_label', 'Kirim Notifikasi Mulai Pengerjaan ke WA');
    }

    /**
     * Update workshop production status and optionally record final settlement income.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:dikerjakan,finishing,siap_kirim,selesai'],
            'worker_note' => ['nullable', 'string', 'max:255'],
            'record_settlement' => ['nullable', 'boolean'],
        ]);

        $newStatus = $validated['status'];
        $settings = ShopSetting::current();

        $titleMap = [
            Order::STATUS_DIKERJAKAN => 'Proses Pemotongan & Perakitan Kayu',
            Order::STATUS_FINISHING => 'Tahap Finishing & Penghalusan',
            Order::STATUS_SIAP_KIRIM => 'Finishing & Siap Kirim',
            Order::STATUS_SELESAI => 'Pesanan Selesai & Diterima',
        ];

        $descMap = [
            Order::STATUS_DIKERJAKAN => 'Sedang dikerjakan oleh tim bengkel PD. Nur Jaya.',
            Order::STATUS_FINISHING => 'Kusen dalam tahap pengamplasan dan finishing akhir.',
            Order::STATUS_SIAP_KIRIM => 'Kusen telah selesai dikerjakan dan siap diambil atau dikirim.',
            Order::STATUS_SELESAI => 'Pesanan telah diterima pelanggan dengan pelunasan selesai.',
        ];

        $recordSettlement = $request->has('record_settlement') ? $request->boolean('record_settlement') : true;

        DB::transaction(function () use ($order, $validated, $newStatus, $titleMap, $descMap, $recordSettlement): void {
            $order->status = $newStatus;
            if (! empty($validated['worker_note'])) {
                $order->worker_note = $validated['worker_note'];
            }
            if ($newStatus === Order::STATUS_SELESAI && $order->completed_at === null) {
                $order->completed_at = now();
            }
            $order->save();

            $description = $descMap[$newStatus];
            if (! empty($validated['worker_note'])) {
                $description .= ' Catatan bengkel: '.$validated['worker_note'];
            }

            OrderStatusLog::query()->create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'title' => $titleMap[$newStatus],
                'description' => $description,
                'changed_by' => Auth::id(),
            ]);

            if ($newStatus === Order::STATUS_SELESAI && $recordSettlement) {
                $paidAlready = (int) FinancialTransaction::query()
                    ->where('order_id', $order->id)
                    ->where('type', 'pemasukan')
                    ->sum('amount');

                $remaining = max(0, $order->total_price - $paidAlready);
                if ($remaining > 0) {
                    FinancialTransaction::query()->create([
                        'transaction_code' => FinancialTransaction::generateTransactionCode(),
                        'order_id' => $order->id,
                        'type' => 'pemasukan',
                        'category' => 'Pelunasan Pesanan',
                        'description' => "Pelunasan Pesanan {$order->order_code} ({$order->customer_name})",
                        'amount' => $remaining,
                        'transaction_date' => now()->toDateString(),
                        'payment_method' => 'tunai',
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            if ($order->user_id) {
                UserNotification::query()->create([
                    'user_id' => $order->user_id,
                    'target_role' => 'pelanggan',
                    'order_id' => $order->id,
                    'title' => "Status {$order->order_code}: ".($titleMap[$newStatus] ?? $newStatus),
                    'message' => $description,
                    'is_read' => false,
                ]);
            }
        });

        $waMessage = "Halo {$order->customer_name}, pembaruan status pesanan {$order->order_code} di {$settings->shop_name}:\n"
            .'Status Terbaru: *'.($titleMap[$newStatus] ?? $newStatus)."*\n"
            .($newStatus === Order::STATUS_SIAP_KIRIM
                ? 'Kusen Anda sudah selesai dan siap diambil atau dikirim. Mohon konfirmasi jadwal pengiriman.'
                : 'Terima kasih telah memesan di Toko Kusen PD. Nur Jaya.');

        return back()
            ->with('success', "Status pesanan {$order->order_code} diperbarui menjadi ".Order::statusLabels()[$newStatus].'.')
            ->with('whatsapp_url', $order->customerWhatsAppUrl($waMessage))
            ->with('whatsapp_label', 'Kirim Update Status ke WA Pelanggan');
    }
}
