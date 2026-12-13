<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Override;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    #[Override]
    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'marcos',
            'email' => 'marcos1010@gmail.com',
            'password' => Hash::make('marcos10'),
            'role' => 'admin'
        ]);
    }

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
            'email'    => $this->user->email,
            'password' => 'marcos10',

        ]);
        $response->assertOk();
        $response->assertJsonStructure(['access_token', 'role']);
    }
}
