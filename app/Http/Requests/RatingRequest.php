<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi nilai rating, dipakai saat memberi dan mengubah rating.
 */
class RatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nilai' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.required' => 'Nilai rating wajib diisi.',
            'nilai.integer' => 'Nilai rating harus berupa bilangan bulat.',
            'nilai.between' => 'Nilai rating harus antara 1 sampai 5.',
        ];
    }
}
