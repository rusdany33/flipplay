<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255', 'unique:medias,judul'],
            'jenis' => ['required', 'string', 'in:film,series,anime,dokumentasi,lainnya'],
            'genre' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'tahun_rilis' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            // Validasi file: harus gambar, tipe jpg/jpeg/png/webp, maksimal 2 MB
            'poster' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'judul.unique' => 'Judul ini sudah dipakai konten lain.',
            'jenis.required' => 'Jenis wajib dipilih.',
            'jenis.in' => 'Jenis harus film, series, anime, dokumentasi, atau lainnya.',
            'genre.max' => 'Genre maksimal 100 karakter.',
            'tahun_rilis.integer' => 'Tahun rilis harus berupa angka.',
            'tahun_rilis.min' => 'Tahun rilis minimal 1900.',
            'tahun_rilis.max' => 'Tahun rilis tidak boleh melebihi tahun ini.',
            'poster.uploaded' => 'Poster gagal diunggah. Ukuran maksimal 2 MB.',
            'poster.image' => 'Poster harus berupa file gambar.',
            'poster.mimes' => 'Poster hanya boleh bertipe jpg, jpeg, png, atau webp.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}
