<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\PenggunaResource;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * POST /api/auth/register  (public)
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => $data['password'], // otomatis di-hash oleh cast 'hashed' di model
            // Role tidak diambil dari request: akun baru selalu user.
            'role' => Pengguna::ROLE_USER,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => new PenggunaResource($pengguna),
        ], 201);
    }

    /**
     * POST /api/auth/login  (public)
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        return $this->respondWithToken($token, 'Login berhasil');
    }

    /**
     * GET /api/me  (protected)
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new PenggunaResource(auth('api')->user()),
        ]);
    }

    /**
     * POST /api/auth/logout  (protected) - token dimasukkan ke blacklist
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil, token sudah tidak berlaku',
        ]);
    }

    /**
     * POST /api/auth/refresh  (protected) - tukar token lama dengan token baru
     */
    public function refresh(): JsonResponse
    {
        return $this->respondWithToken(auth('api')->refresh(), 'Token berhasil diperbarui');
    }

    private function respondWithToken(string $token, string $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'user' => new PenggunaResource(auth('api')->setToken($token)->user()),
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() * 60, // detik
            ],
        ]);
    }
}
