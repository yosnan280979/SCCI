<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_login_page_is_accessible(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->withoutMiddleware();

        $response = $this->from('/login')->post('/login', [
            'Usuario'  => 'unknown_user_test',
            'password' => 'wrong_password_test',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('Usuario');
    }
}
