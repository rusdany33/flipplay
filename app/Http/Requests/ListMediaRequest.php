<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi filter katalog (GET /api/v1/medias).
 * Tanpa ini, parameter aneh seperti ?search[]=x membuat server error 500.
 */
class ListMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'string', 'in:film,series,anime,dokumentasi,lainnya'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.string' => 'Kata pencarian harus berupa teks.',
            'search.max' => 'Kata pencarian maksimal 100 karakter.',
            'jenis.in' => 'Jenis harus film, series, anime, dokumentasi, atau lainnya.',
        ];
    }
}
