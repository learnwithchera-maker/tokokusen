<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Display registered customers with order summary metrics.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));

        $customers = User::query()
            ->where('role', 'pelanggan')
            ->withCount('orders')
            ->withSum('orders', 'total_price')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.pelanggan', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }
}
