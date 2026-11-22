<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Media::query();

        // Filter pencarian berdasarkan judul
        if ($request->has('search') && $request->input('search') !== '') {
            $query->where('judul', 'like', '%' . $request->input('search') . '%');
        }

        // Filter berdasarkan jenis
        if ($request->has('jenis') && $request->input('jenis') !== '') {
            $query->where('jenis', $request->input('jenis'));
        }

        $medias = $query->orderBy('judul')->get();

        return response()->json([
            'success' => true,
            'data' => MediaResource::collection($medias),
            'meta' => [
                'total' => $medias->count(),
            ],
        ]);
    }

    public function show(Media $media): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new MediaResource($media->load('pengguna')),
        ]);
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan',
            'data' => new MediaResource($media),
        ], 201);
    }

    public function update(UpdateMediaRequest $request, Media $media): JsonResponse
    {
        $media->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil diperbarui',
            'data' => new MediaResource($media),
        ]);
    }

    public function destroy(Media $media): JsonResponse
    {
        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus',
        ]);
    }

    /**
     * Custom action: Add media to a user's collection
     * POST /api/v1/medias/{media}/add-to-collection/{pengguna}
     */
    public function addToCollection(Media $media, \App\Models\Pengguna $pengguna): JsonResponse
    {
        $media->pengguna()->attach($pengguna);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna',
            'data' => [
                'media_id' => $media->id,
                'pengguna_id' => $pengguna->id,
            ],
        ]);
    }

    /**
     * Custom action: Remove media from a user's collection
     * DELETE /api/v1/medias/{media}/remove-from-collection/{pengguna}
     */
    public function removeFromCollection(Media $media, \App\Models\Pengguna $pengguna): JsonResponse
    {
        $media->pengguna()->detach($pengguna);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus dari koleksi pengguna',
            'data' => [
                'media_id' => $media->id,
                'pengguna_id' => $pengguna->id,
            ],
        ]);
    }
}
