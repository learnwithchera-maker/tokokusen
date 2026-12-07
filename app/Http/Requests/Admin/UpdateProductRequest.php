<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'wood_type_id' => ['required', 'exists:wood_types,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'default_height_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'default_width_cm' => ['required', 'integer', 'min:20', 'max:500'],
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'min_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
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
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'wood_type_id.required' => 'Jenis kayu produk wajib dipilih.',
            'name.required' => 'Nama desain kusen wajib diisi.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'image.image' => 'Berkas produk harus berupa gambar.',
            'image.mimes' => 'Gambar produk harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar produk maksimal 2 MB.',
        ];
    }
}
