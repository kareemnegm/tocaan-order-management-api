<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    /**
     * Register a new user.
     *
     * @param array $data
     * @return array
     */
    public function register(array $data): array
    {
        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $token = JWTAuth::fromUser($user);

            return [
                'user' => $user,
                'token' => $token
            ];
        } catch (\Exception $e) {
            throw ValidationException::withMessages(['message' => __('errors.auth.registration_failed')]);
        }
    }

    /**
     * Login user and return JWT token.
     *
     * @param array $credentials
     * @return array
     * @throws AuthenticationException
     */
    public function login(array $credentials): array
    {
        if (!$token = JWTAuth::attempt($credentials)) {
            throw new AuthenticationException(__('errors.auth.invalid_credentials'));
        }

        $user = auth()->user();

        return [
            'user' => $user,
            'token' => $token
        ];
    }



    /**
     * Logout user (invalidate token).
     *
     * @return void
     */
    public function logout(): void
    {
        JWTAuth::invalidate(JWTAuth::getToken());
    }
}
