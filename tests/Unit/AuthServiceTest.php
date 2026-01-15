<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthService $authService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authService = app(AuthService::class);
    }

    /**
     * Test user registration successfully.
     */
    public function test_user_registration_successfully(): void
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ];

        $result = $this->authService->register($data);

        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertInstanceOf(User::class, $result['user']);
        $this->assertNotEmpty($result['token']);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
        ]);
    }

    /**
     * Test user login successfully.
     */
    public function test_user_login_successfully(): void
    {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
        ]);

        $result = $this->authService->login([
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertNotEmpty($result['token']);
        $this->assertEquals($user->id, $result['user']->id);
    }

    /**
     * Test user login with invalid credentials.
     */
    public function test_user_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->expectException(AuthenticationException::class);

        $this->authService->login([
            'email' => 'john@example.com',
            'password' => 'wrongpassword',
        ]);
    }

    /**
     * Test user logout successfully.
     */
    public function test_user_logout_successfully(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        // Set the token in JWT auth
        request()->headers->set('Authorization', 'Bearer ' . $token);
        auth('api')->setToken($token);

        $this->authService->logout();

        $this->assertTrue(true); // If no exception, logout succeeded
    }
}
