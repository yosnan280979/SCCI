<?php

namespace Tests\Feature;

use App\Services\SettingsService;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlataformaTest extends TestCase
{
    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_mi_trabajo_requires_auth(): void
    {
        $this->get('/mi-trabajo')->assertRedirect('/login');
    }

    public function test_totp_code_is_verified(): void
    {
        $s = app(TotpService::class);
        $secret = $s->generarSecreto();
        $code = $s->code($secret);
        $this->assertTrue($s->verificar($secret, $code));
        $this->assertFalse($s->verificar($secret, '000000'));
    }

    public function test_settings_have_defaults(): void
    {
        $this->assertSame(8, (int) SettingsService::DEFAULTS['pwd_min_length']);
        $this->assertSame(90, (int) SettingsService::DEFAULTS['pwd_expire_days']);
    }

    public function test_api_token_requires_credentials(): void
    {
        $this->postJson('/api/token', [])->assertStatus(422);
    }
}
