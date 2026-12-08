<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Mengambil token yang tersimpan di konfigurasi
        $validToken = config('services.api.token');

        // Mengambil Bearer Token dari request
        $incoming = $request->bearerToken();

        // Memeriksa apakah token kosong atau tidak sesuai
        if (
            !$incoming ||
            !$validToken ||
            !hash_equals($validToken, $incoming)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid or missing API token'
            ], 401);
        }

        // Jika token benar, lanjutkan request
        return $next($request);
    }
}