<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadDpProofRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'dp_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'dp_paid_amount' => ['required', 'integer', 'min:10000'],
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
            'dp_proof.required' => 'Silakan unggah foto atau tangkapan layar bukti transfer DP.',
            'dp_proof.mimes' => 'Bukti transfer harus berupa gambar JPG, PNG, atau WebP.',
            'dp_proof.max' => 'Ukuran gambar bukti transfer maksimal 3 MB.',
            'dp_paid_amount.required' => 'Nominal transfer DP wajib diisi.',
            'dp_paid_amount.min' => 'Nominal DP minimal Rp 10.000.',
        ];
    }
}
