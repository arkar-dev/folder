<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], Response::HTTP_UNAUTHORIZED);
        }

        if (! empty($roles)) {
            if (method_exists($user, 'hasAnyRole')) {
                if (! $user->hasAnyRole($roles)) {
                    return response()->json(['message' => 'Forbidden.'], Response::HTTP_FORBIDDEN);
                }
            } elseif (! in_array($user->role, $roles, true)) {
                return response()->json(['message' => 'Forbidden.'], Response::HTTP_FORBIDDEN);
            }
        }

        return $next($request);
    }
}

