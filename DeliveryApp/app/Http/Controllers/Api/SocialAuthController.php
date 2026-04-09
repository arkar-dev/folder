<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

class SocialAuthController extends Controller
{
    public function __construct(
        protected JwtService $jwt,
    ) {}

    public function handleProviderCallback(Request $request): JsonResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
        ]);

        try {
            // Retrieve the user from Google using the provided access token
            $socialUser = Socialite::driver('google')->stateless()->userFromToken($request->input('token'));
        } catch (\Exception $e) {
            Log::error('Social authentication failed: '.$e->getMessage());

            return response()->json(['message' => 'Invalid or expired token.'], Response::HTTP_UNAUTHORIZED);
        }

        // Find existing user by provider ID or email
        $user = User::where('provider_id', $socialUser->getId())
            ->orWhere('email', $socialUser->getEmail())
            ->first();

        // Create user if they don't exist
        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? 'Google User',
                'email' => $socialUser->getEmail(),
                'provider' => 'google',
                'provider_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
                'role' => 'customer', // Default role
                'password' => null,
            ]);
        } else {
            // Update provider details if they logged in with Google via an existing email
            $user->update([
                'provider' => 'google',
                'provider_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
            ]);
        }

        // Issue JWT tokens for your API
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
                'avatar' => $user->avatar,
            ],
        ]);
    }
}
