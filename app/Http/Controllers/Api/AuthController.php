<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * AuthController constructor.
     *
     * @param AuthService $authService
     */
    public function __construct(
        private AuthService $authService
    ) {
    }

    /**
     * Register a new user.
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $this->authService->register($request->validated());

        return $this->responseData([
            'user' => new UserResource($data['user']),
            'token' => $data['token'],
        ], __('messages.auth.registered_successfully'), 201);
    }

    /**
     * Login user and return JWT token.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $this->authService->login($request->only('email', 'password'));

        return $this->responseData([
            'user' => new UserResource($data['user']),
            'token' => $data['token']
        ], __('messages.auth.login_successful'));
    }

    /**
     * Logout user (invalidate token).
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return $this->showMessage(__('messages.auth.logout_successful'));
    }
}
