<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreWoodTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'price_per_m2' => ['required', 'integer', 'min:10000'],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'description' => ['nullable', 'string', 'max:500'],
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
            'name.required' => 'Nama jenis kayu wajib diisi.',
            'price_per_m2.required' => 'Harga per m² wajib diisi.',
            'price_per_m2.min' => 'Harga per m² minimal Rp 10.000.',
            'color_hex.required' => 'Warna sampel kayu wajib dipilih.',
            'color_hex.regex' => 'Format warna harus berupa kode hex valid (contoh: #A36A2E).',
        ];
    }
}
