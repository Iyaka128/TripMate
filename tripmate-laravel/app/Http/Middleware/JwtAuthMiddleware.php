<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthMiddleware
{
    public function __construct(private readonly JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Unauthorized. Sertakan token pada header Authorization: Bearer.',
            ], 401);
        }

        try {
            $user = $this->jwt->userFromToken($token);
        } catch (RuntimeException|\Throwable $exception) {
            return response()->json([
                'message' => 'Unauthorized. Token tidak valid atau telah kedaluwarsa.',
            ], 401);
        }

        auth()->setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
