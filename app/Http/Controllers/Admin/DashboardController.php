<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the workshop admin overview dashboard.
     */
    public function index(): View
    {
        $perluKonfirmasi = Order::query()
            ->where('status', Order::STATUS_MENUNGGU_KONFIRMASI)
            ->count();

        $verifikasiDp = Order::query()
            ->whereIn('status', [Order::STATUS_MENUNGGU_DP, Order::STATUS_VERIFIKASI_DP])
            ->count();

        $dalamPengerjaan = Order::query()
            ->whereIn('status', [Order::STATUS_DIKERJAKAN, Order::STATUS_FINISHING])
            ->count();

        $selesai = Order::query()
            ->whereIn('status', [Order::STATUS_SIAP_KIRIM, Order::STATUS_SELESAI])
            ->count();

        $recentOrders = Order::query()
            ->with(['product', 'woodType'])
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::query()
            ->with(['category', 'woodType'])
            ->where('is_active', true)
            ->whereColumn('stock', '<=', 'min_stock_threshold')
            ->orderBy('stock')
            ->get();

        $pemasukanBulanIni = FinancialTransaction::query()
            ->where('type', 'pemasukan')
            ->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        $pengeluaranBulanIni = FinancialTransaction::query()
            ->where('type', 'pengeluaran')
            ->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        return view('admin.dashboard', [
            'perluKonfirmasi' => $perluKonfirmasi,
            'verifikasiDp' => $verifikasiDp,
            'dalamPengerjaan' => $dalamPengerjaan,
            'selesai' => $selesai,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'pemasukanBulanIni' => (int) $pemasukanBulanIni,
            'pengeluaranBulanIni' => (int) $pengeluaranBulanIni,
        ]);
    }
}
