<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    // php artisan test tests/Feature/UserControllerTest.php --filter=test_user_register_sucess
    public function test_user_register_sucess()
    {
        $response = $this->postJson('api/auth/register', [
            'name' => 'marcos lucas',
            'email' => 'marcos10@gmail.com',
            'password' => Hash::make('marcos123'),
            'role' => 'admin',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('users', ['email' => 'marcos10@gmail.com']);
    }
    // php artisan test tests/Feature/UserControllerTest.php --filter=test_register_user_fails
    public function test_register_user_fails()
    {
        $response = $this->postJson('api/auth/register', [
            'name' => 'marcos lucas',
            'password' => Hash::make('marcos123'),
            'role' => 'admin',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonStructure(['errors' => ['email']]);
    }

    // php artisan test tests/Feature/UserControllerTest.php --filter=test_user_login_sucess
    public function test_user_login_sucess(): void
    {
        $response = $this->postJson('api/auth/login', [
            'email' => 'marcos@gmail.com',
            'password' => '1234567',

        ]);
        $response->assertOk();
        $response->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'role']);
    }
}
