<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Creator Studio: CRUD konten milik creator yang sedang login.
 * Semua route di sini dilindungi middleware auth:api + role:creator.
 */
class ContentController extends Controller
{
    /**
     * GET /api/v1/studio/contents - daftar konten milik creator
     */
    public function index(): JsonResponse
    {
        $contents = auth('api')->user()->contents()->with('creator')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => MediaResource::collection($contents),
            'meta' => ['total' => $contents->count()],
        ]);
    }

    /**
     * POST /api/v1/studio/contents - buat konten baru + upload poster (multipart/form-data)
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = collect($request->validated())->except('poster')->all();
        $data['creator_id'] = auth('api')->id();

        if ($request->hasFile('poster')) {
            // Disimpan ke storage/app/public/posters dengan nama acak (hashName)
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $media = Media::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil dibuat',
            'data' => new MediaResource($media->load('creator')),
        ], 201);
    }

    /**
     * GET /api/v1/studio/contents/{media}
     */
    public function show(Media $media): JsonResponse
    {
        if ($response = $this->denyIfNotOwner($media)) {
            return $response;
        }

        return response()->json([
            'success' => true,
            'data' => new MediaResource($media->load('creator')->loadCount('pengguna')),
        ]);
    }

    /**
     * PATCH/PUT /api/v1/studio/contents/{media}
     * Untuk kirim file di Postman pakai POST + field "_method=PATCH" (form-data).
     */
    public function update(UpdateMediaRequest $request, Media $media): JsonResponse
    {
        if ($response = $this->denyIfNotOwner($media)) {
            return $response;
        }

        $data = collect($request->validated())->except('poster')->all();

        if ($request->hasFile('poster')) {
            // Hapus poster lama agar storage tidak menumpuk file yatim
            if ($media->poster_path) {
                Storage::disk('public')->delete($media->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $media->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil diperbarui',
            'data' => new MediaResource($media->fresh('creator')),
        ]);
    }

    /**
     * DELETE /api/v1/studio/contents/{media}
     */
    public function destroy(Media $media): JsonResponse
    {
        if ($response = $this->denyIfNotOwner($media)) {
            return $response;
        }

        if ($media->poster_path) {
            Storage::disk('public')->delete($media->poster_path);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil dihapus',
        ]);
    }

    /**
     * Creator hanya boleh mengelola konten miliknya sendiri.
     */
    private function denyIfNotOwner(Media $media): ?JsonResponse
    {
        if ($media->creator_id !== auth('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Konten ini bukan milik Anda.',
            ], 403);
        }

        return null;
    }
}
