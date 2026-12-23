<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Endpoint katalog (public) + koleksi milik pengguna yang login (protected).
 * Operasi tambah/ubah/hapus media dipindah ke Creator Studio (khusus role creator).
 */
class MediaController extends Controller
{
    /**
     * GET /api/v1/medias  (public)
     */
    public function index(ListMediaRequest $request): JsonResponse
    {
        $query = Media::query()->with('creator');

        // Filter pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->input('search') . '%');
        }

        // Filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->input('jenis'));
        }

        // Konten terbaru di urutan teratas
        $medias = $query->latest('id')->get();

        return response()->json([
            'success' => true,
            'data' => MediaResource::collection($medias),
            'meta' => [
                'total' => $medias->count(),
            ],
        ]);
    }

    /**
     * GET /api/v1/medias/{media}  (public)
     */
    public function show(Media $media): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new MediaResource($media->load('creator')->loadCount('pengguna')),
        ]);
    }

    /**
     * GET /api/v1/my-collection  (protected: semua role)
     */
    public function myCollection(): JsonResponse
    {
        $medias = auth('api')->user()->media()->with('creator')->orderBy('judul')->get();

        return response()->json([
            'success' => true,
            'data' => MediaResource::collection($medias),
            'meta' => ['total' => $medias->count()],
        ]);
    }

    /**
     * POST /api/v1/medias/{media}/collection  (protected: semua role)
     */
    public function addToCollection(Media $media): JsonResponse
    {
        $pengguna = auth('api')->user();

        if ($pengguna->media()->whereKey($media->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Media sudah ada di koleksi Anda',
            ], 409);
        }

        $pengguna->media()->attach($media->id);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke koleksi Anda',
            'data' => [
                'media_id' => $media->id,
                'pengguna_id' => $pengguna->id,
            ],
        ], 201);
    }

    /**
     * DELETE /api/v1/medias/{media}/collection  (protected: semua role)
     */
    public function removeFromCollection(Media $media): JsonResponse
    {
        $pengguna = auth('api')->user();

        if (! $pengguna->media()->detach($media->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ada di koleksi Anda',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus dari koleksi Anda',
            'data' => [
                'media_id' => $media->id,
                'pengguna_id' => $pengguna->id,
            ],
        ]);
    }
}
