<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_with_valid_credentials(): void
    {
        User::create([
            'name' => 'Ahmed Al-Faqih',
            'email' => 'ahmed.alfaqih.dev@gmail.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        $response = $this->postJson('/login', [
            'email' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);
    }

    public function test_login_fails_with_invalid_password(): void
    {
        $response = $this->postJson('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
                 ->assertJson(['success' => false]);
    }
}
