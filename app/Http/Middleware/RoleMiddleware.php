<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi berbasis role.
 * Pemakaian di route: ->middleware('role:creator') atau 'role:user,creator'
 * Harus dipasang SETELAH middleware autentikasi (auth:api).
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (! $user->hasRole(...$roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Fitur ini hanya untuk role: ' . implode(', ', $roles) . '.',
                'your_role' => $user->role,
            ], 403);
        }

        return $next($request);
    }
}
