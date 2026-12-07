<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'design_source' => ['required', 'in:template,custom'],
            'product_id' => ['nullable', 'required_if:design_source,template', 'exists:products,id'],
            'custom_design' => ['nullable', 'required_if:design_source,custom', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'wood_type_id' => ['required', 'exists:wood_types,id'],
            'height_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'width_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'deadline_date' => ['required', 'date', 'after_or_equal:today'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_whatsapp' => ['required', 'string', 'min:8', 'max:30'],
            'customer_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom validation error messages in Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'design_source.required' => 'Pilih sumber desain terlebih dahulu.',
            'product_id.required_if' => 'Pilih salah satu desain template toko.',
            'custom_design.required_if' => 'Unggah berkas desain custom Anda.',
            'custom_design.mimes' => 'Berkas desain custom harus berformat JPG, PNG, atau PDF.',
            'custom_design.max' => 'Ukuran berkas desain maksimal 5 MB.',
            'wood_type_id.required' => 'Pilih jenis kayu yang diinginkan.',
            'height_cm.required' => 'Tinggi kusen wajib diisi.',
            'height_cm.min' => 'Tinggi kusen minimal 20 cm.',
            'width_cm.required' => 'Lebar kusen wajib diisi.',
            'width_cm.min' => 'Lebar kusen minimal 20 cm.',
            'quantity.required' => 'Jumlah unit kusen wajib diisi.',
            'quantity.min' => 'Minimal pemesanan adalah 1 unit.',
            'deadline_date.required' => 'Target tanggal selesai wajib diisi.',
            'deadline_date.after_or_equal' => 'Target tanggal selesai tidak boleh di masa lalu.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp wajib diisi untuk notifikasi pesanan.',
        ];
    }
}
