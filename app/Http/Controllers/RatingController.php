<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingRequest;
use App\Http\Resources\RatingResource;
use App\Models\Media;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;

/**
 * Rating media milik pengguna yang login (protected: semua role).
 * Pengguna selalu diambil dari token, bukan dari request, sehingga
 * tidak ada cara untuk melihat atau mengubah rating orang lain.
 */
class RatingController extends Controller
{
    /**
     * GET /api/v1/my-ratings
     */
    public function index(): JsonResponse
    {
        $ratings = auth('api')->user()->ratings()->with('media')->latest('updated_at')->get();

        return response()->json([
            'success' => true,
            'data' => RatingResource::collection($ratings),
            'meta' => ['total' => $ratings->count()],
        ]);
    }

    /**
     * GET /api/v1/medias/{media}/rating
     */
    public function show(Media $media): JsonResponse
    {
        $rating = $this->findMyRating($media);

        if (! $rating) {
            return $this->notRatedResponse();
        }

        return response()->json([
            'success' => true,
            'data' => new RatingResource($rating),
        ]);
    }

    /**
     * POST /api/v1/medias/{media}/rating
     */
    public function store(RatingRequest $request, Media $media): JsonResponse
    {
        if ($this->findMyRating($media)) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah memberi rating pada media ini. Ubah rating yang sudah ada.',
            ], 409);
        }

        $rating = auth('api')->user()->ratings()->create([
            'media_id' => $media->id,
            'nilai' => $request->validated('nilai'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rating berhasil diberikan',
            'data' => new RatingResource($rating),
        ], 201);
    }

    /**
     * PUT /api/v1/medias/{media}/rating
     */
    public function update(RatingRequest $request, Media $media): JsonResponse
    {
        $rating = $this->findMyRating($media);

        if (! $rating) {
            return $this->notRatedResponse();
        }

        $rating->update(['nilai' => $request->validated('nilai')]);

        return response()->json([
            'success' => true,
            'message' => 'Rating berhasil diubah',
            'data' => new RatingResource($rating),
        ]);
    }

    /**
     * DELETE /api/v1/medias/{media}/rating
     */
    public function destroy(Media $media): JsonResponse
    {
        $rating = $this->findMyRating($media);

        if (! $rating) {
            return $this->notRatedResponse();
        }

        $rating->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rating berhasil dihapus',
        ]);
    }

    private function findMyRating(Media $media): ?Rating
    {
        return auth('api')->user()->ratings()->where('media_id', $media->id)->first();
    }

    private function notRatedResponse(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Kamu belum memberi rating pada media ini.',
        ], 404);
    }
}
