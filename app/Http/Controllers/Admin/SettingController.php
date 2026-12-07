<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display shop configuration settings form.
     */
    public function index(): View
    {
        return view('admin.pengaturan', [
            'settings' => ShopSetting::current(),
        ]);
    }

    /**
     * Update shop profile, WhatsApp contact, bank details, and ordering defaults.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'min:8', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'max:60'],
            'bank_account_holder' => ['required', 'string', 'max:150'],
            'default_dp_percentage' => ['required', 'integer', 'min:10', 'max:100'],
            'normal_lead_days' => ['required', 'integer', 'min:1', 'max:60'],
            'rush_threshold_days' => ['required', 'integer', 'min:1', 'max:14'],
        ], [
            'shop_name.required' => 'Nama toko wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp admin wajib diisi.',
            'bank_name.required' => 'Nama bank wajib diisi.',
            'bank_account_number.required' => 'Nomor rekening wajib diisi.',
            'bank_account_holder.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        ShopSetting::current()->update($validated);

        return back()->with('success', 'Pengaturan toko PD. Nur Jaya berhasil disimpan.');
    }
}
