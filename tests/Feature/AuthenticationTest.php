<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_users_can_authenticate_with_password(): void
    {
        $this->seed();

        $emails = [
            'doctor@therapycare.com',
            'admin@therapycare.com',
            'admin@alrahman.com',
        ];

        foreach ($emails as $email) {
            $user = User::where('email', $email)->first();
            $this->assertNotNull($user, "User with email {$email} was not found.");
            $this->assertTrue(Hash::check('password', $user->password), "Password check failed for {$email}");
            $this->assertTrue($user->is_admin, "User {$email} is not admin.");

            $attempt = Auth::attempt(['email' => $email, 'password' => 'password']);
            $this->assertTrue($attempt, "Auth::attempt failed for {$email}");
        }
    }
}
