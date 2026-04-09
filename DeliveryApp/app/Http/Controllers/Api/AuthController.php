<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function __construct(
        protected JwtService $jwt,
    ) {}

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        /** @var \App\Models\User|null $user */
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], Response::HTTP_UNAUTHORIZED);
        }

        $accessToken = $this->jwt->createToken($user);
        $refreshToken = $this->jwt->createRefreshToken($user);

        return response()->json([
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => 900,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $request->validate([
            'refresh_token' => ['required', 'string'],
        ]);

        $payload = $this->jwt->decode($request->input('refresh_token'));

        if (! $payload || ($payload['type'] ?? null) !== 'refresh') {
            return response()->json(['message' => 'Invalid refresh token.'], Response::HTTP_UNAUTHORIZED);
        }

        /** @var \App\Models\User|null $user */
        $user = User::find($payload['sub'] ?? null);

        if (! $user) {
            return response()->json(['message' => 'Invalid refresh token.'], Response::HTTP_UNAUTHORIZED);
        }

        $accessToken = $this->jwt->createToken($user);

        return response()->json([
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'expires_in' => 900,
        ]);
    }

    public function logout(): JsonResponse
    {
        return response()->json(['message' => 'Logged out.']);
    }
}

