<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255', Rule::unique('medias', 'judul')->ignore($this->route('media'))],
            'jenis' => ['required', 'string', 'in:film,series,anime,dokumentasi,lainnya'],
            'genre' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'tahun_rilis' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
        ];
    }
}
