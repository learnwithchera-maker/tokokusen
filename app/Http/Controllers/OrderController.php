<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UploadDpProofRequest;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\StandardSize;
use App\Models\UserNotification;
use App\Models\WoodType;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display the custom or template kusen order form.
     */
    public function create(Request $request): View
    {
        $settings = ShopSetting::current();

        $products = Product::query()
            ->with(['category', 'woodType'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $woodTypes = WoodType::query()
            ->where('is_active', true)
            ->orderByDesc('price_per_m2')
            ->get();

        $standardSizes = StandardSize::query()
            ->with('category')
            ->where('is_active', true)
            ->get();

        $selectedProduct = null;
        if ($request->filled('desain')) {
            $selectedProduct = $products->firstWhere('slug', $request->query('desain'));
        }

        $reorder = null;
        if ($request->filled('pesan_ulang')) {
            $reorder = Order::query()
                ->with(['product', 'woodType'])
                ->where('order_code', $request->query('pesan_ulang'))
                ->first();
            if ($reorder?->product) {
                $selectedProduct = $products->firstWhere('id', $reorder->product_id);
            }
        }

        if ($selectedProduct === null) {
            $selectedProduct = $products->firstWhere('stock', '>', 0) ?? $products->first();
        }

        $initialMode = ($reorder && $reorder->design_source === 'custom') ? 'custom' : 'template';
        $initialWoodId = $reorder?->wood_type_id
            ?? $selectedProduct?->wood_type_id
            ?? $woodTypes->first()?->id;

        $initialHeight = $reorder?->height_cm ?? $selectedProduct?->default_height_cm ?? 210;
        $initialWidth = $reorder?->width_cm ?? $selectedProduct?->default_width_cm ?? 90;
        $initialQuantity = $reorder?->quantity ?? 2;

        return view('pelanggan.pesan-kusen', [
            'products' => $products,
            'woodTypes' => $woodTypes,
            'standardSizes' => $standardSizes,
            'settings' => $settings,
            'selectedProduct' => $selectedProduct,
            'initialMode' => $initialMode,
            'initialWoodId' => $initialWoodId,
            'initialHeight' => $initialHeight,
            'initialWidth' => $initialWidth,
            'initialQuantity' => $initialQuantity,
            'defaultDeadline' => now()->addDays($settings->normal_lead_days)->toDateString(),
        ]);
    }

    /**
     * Store a newly submitted kusen order and return a WhatsApp summary link.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $settings = ShopSetting::current();
        $validated = $request->validated();

        $woodType = WoodType::query()->findOrFail($validated['wood_type_id']);
        $product = null;

        if ($validated['design_source'] === 'template') {
            $product = Product::query()->findOrFail($validated['product_id']);
            if ($product->stock < (int) $validated['quantity']) {
                return back()
                    ->withInput()
                    ->with('error', "Maaf, stok {$product->name} saat ini tersisa {$product->stock} unit. Silakan kurangi jumlah atau pilih desain lain.");
            }
        }

        $customDesignPath = null;
        if ($validated['design_source'] === 'custom' && $request->hasFile('custom_design')) {
            $customDesignPath = $request->file('custom_design')->store('custom-designs', 'public');
        }

        $heightCm = (int) $validated['height_cm'];
        $widthCm = (int) $validated['width_cm'];
        $quantity = (int) $validated['quantity'];
        $areaM2 = round(($heightCm / 100) * ($widthCm / 100), 2);
        $totalPrice = (int) round($areaM2 * $quantity * $woodType->price_per_m2);
        $dpAmount = (int) round($totalPrice * ($settings->default_dp_percentage / 100));

        $deadline = Carbon::parse($validated['deadline_date'])->startOfDay();
        $daysUntilDeadline = today()->diffInDays($deadline, false);
        $isRushOrder = $daysUntilDeadline <= $settings->rush_threshold_days;

        $order = DB::transaction(function () use (
            $validated,
            $product,
            $customDesignPath,
            $woodType,
            $heightCm,
            $widthCm,
            $areaM2,
            $quantity,
            $totalPrice,
            $dpAmount,
            $deadline,
            $isRushOrder
        ): Order {
            $order = Order::query()->create([
                'order_code' => Order::generateOrderCode(),
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_whatsapp' => $validated['customer_whatsapp'],
                'design_source' => $validated['design_source'],
                'product_id' => $product?->id,
                'custom_design_path' => $customDesignPath,
                'wood_type_id' => $woodType->id,
                'height_cm' => $heightCm,
                'width_cm' => $widthCm,
                'area_m2' => $areaM2,
                'quantity' => $quantity,
                'price_per_m2_snapshot' => $woodType->price_per_m2,
                'total_price' => $totalPrice,
                'dp_amount' => $dpAmount,
                'deadline_date' => $deadline->toDateString(),
                'is_rush_order' => $isRushOrder,
                'customer_notes' => $validated['customer_notes'] ?? null,
                'status' => Order::STATUS_MENUNGGU_KONFIRMASI,
                'stock_deducted' => false,
            ]);

            OrderStatusLog::query()->create([
                'order_id' => $order->id,
                'status' => Order::STATUS_MENUNGGU_KONFIRMASI,
                'title' => 'Pesanan Diterima Sistem',
                'description' => $isRushOrder
                    ? 'Pesanan kilat diterima. Menunggu konfirmasi jadwal pengerjaan oleh admin.'
                    : 'Menunggu konfirmasi ketersediaan dan jadwal pengerjaan oleh admin.',
                'changed_by' => Auth::id(),
            ]);

            UserNotification::query()->create([
                'user_id' => null,
                'target_role' => 'admin',
                'order_id' => $order->id,
                'title' => $isRushOrder
                    ? "Pesanan Kilat Baru ({$order->order_code})"
                    : "Pesanan Baru ({$order->order_code})",
                'message' => "{$order->customer_name} memesan {$order->quantity} unit {$order->design_title} ({$order->height_cm}×{$order->width_cm} cm).",
                'is_read' => false,
            ]);

            return $order;
        });

        $waMessage = "Halo {$settings->shop_name}, saya {$order->customer_name} baru saja mengirim pesanan kusen:\n"
            ."Kode Pesanan: {$order->order_code}\n"
            ."Desain: {$order->design_title}\n"
            ."Kayu: {$woodType->name}\n"
            ."Ukuran: {$order->height_cm} x {$order->width_cm} cm ({$order->quantity} unit)\n"
            .'Target Selesai: '.$deadline->translatedFormat('d M Y').($isRushOrder ? ' (Pesanan Kilat)' : '')."\n"
            .'Estimasi Total: '.Order::formatRupiah($order->total_price)."\n"
            .'Mohon konfirmasi pesanannya. Terima kasih.';

        $whatsappUrl = $order->adminWhatsAppUrl($waMessage);

        $redirectRoute = Auth::check()
            ? route('orders.my')
            : route('orders.track', ['kode' => $order->order_code]);

        return redirect($redirectRoute)
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat! Silakan kirim detail ke WhatsApp atau pantau statusnya.")
            ->with('whatsapp_url', $whatsappUrl)
            ->with('whatsapp_label', 'Kirim Detail Pesanan ke WhatsApp');
    }

    /**
     * List orders belonging to the authenticated customer.
     */
    public function myOrders(Request $request): View
    {
        $user = $request->user();
        $orders = Order::query()
            ->with(['product', 'woodType'])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if ($user->phone) {
                    $query->orWhere('customer_whatsapp', $user->phone);
                }
            })
            ->latest()
            ->get();

        return view('pelanggan.pesanan-saya', [
            'orders' => $orders,
            'settings' => ShopSetting::current(),
        ]);
    }

    /**
     * Upload a down-payment (DP) transfer receipt for an order.
     */
    public function uploadDpProof(UploadDpProofRequest $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && $order->user_id !== $user->id && $order->customer_whatsapp !== $user->phone) {
            abort(403, 'Anda tidak berhak mengunggah bukti pembayaran untuk pesanan ini.');
        }

        if ($order->status === Order::STATUS_DITOLAK || $order->status === Order::STATUS_SELESAI) {
            return back()->with('error', 'Status pesanan tidak memungkinkan upload bukti DP.');
        }

        $validated = $request->validated();

        if ($order->dp_proof_path) {
            Storage::disk('public')->delete($order->dp_proof_path);
        }

        $proofPath = $request->file('dp_proof')->store('dp-proofs', 'public');

        DB::transaction(function () use ($order, $proofPath, $validated, $user): void {
            $order->update([
                'dp_proof_path' => $proofPath,
                'dp_paid_amount' => (int) $validated['dp_paid_amount'],
                'dp_uploaded_at' => now(),
                'status' => Order::STATUS_VERIFIKASI_DP,
            ]);

            OrderStatusLog::query()->create([
                'order_id' => $order->id,
                'status' => Order::STATUS_VERIFIKASI_DP,
                'title' => 'Bukti Transfer DP Diunggah',
                'description' => 'Nominal '.Order::formatRupiah((int) $validated['dp_paid_amount']).' menunggu verifikasi admin.',
                'changed_by' => $user->id,
            ]);

            UserNotification::query()->create([
                'user_id' => null,
                'target_role' => 'admin',
                'order_id' => $order->id,
                'title' => "Verifikasi DP ({$order->order_code})",
                'message' => "{$order->customer_name} telah mengunggah bukti transfer DP sebesar ".Order::formatRupiah((int) $validated['dp_paid_amount']).'.',
                'is_read' => false,
            ]);
        });

        $waMessage = "Halo admin, saya telah mengunggah bukti DP untuk pesanan {$order->order_code} sebesar ".Order::formatRupiah((int) $validated['dp_paid_amount']).'. Mohon diverifikasi.';

        return redirect()
            ->route('orders.my')
            ->with('success', "Bukti DP untuk {$order->order_code} berhasil diunggah dan sedang menunggu verifikasi admin.")
            ->with('whatsapp_url', $order->adminWhatsAppUrl($waMessage))
            ->with('whatsapp_label', 'Konfirmasi Upload DP via WhatsApp');
    }

    /**
     * Track order progress publicly by order code.
     */
    public function track(Request $request): View
    {
        $code = trim((string) $request->query('kode', ''));
        $order = null;
        $searched = $code !== '';

        if ($searched) {
            $order = Order::query()
                ->with(['product', 'woodType', 'statusLogs'])
                ->where('order_code', $code)
                ->first();
        } elseif (Auth::check()) {
            $order = Order::query()
                ->with(['product', 'woodType', 'statusLogs'])
                ->where('user_id', Auth::id())
                ->latest()
                ->first();
            $code = $order?->order_code ?? '';
        }

        return view('pelanggan.cek-status', [
            'kode' => $code,
            'order' => $order,
            'searched' => $searched,
            'settings' => ShopSetting::current(),
        ]);
    }
}
