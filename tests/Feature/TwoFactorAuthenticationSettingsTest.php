<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwoFactorAuthenticationSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_factor_authentication_cannot_be_enabled(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->post('/user/two-factor-authentication')->assertNotFound();

        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_recovery_codes_cannot_be_accessed_or_regenerated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/user/two-factor-recovery-codes')->assertNotFound();
        $this->post('/user/two-factor-recovery-codes')->assertNotFound();
    }

    public function test_two_factor_authentication_cannot_be_disabled_or_queried(): void
    {
        $this->actingAs(User::factory()->create());

        $this->delete('/user/two-factor-authentication')->assertNotFound();
        $this->get('/user/two-factor-qr-code')->assertNotFound();
    }
}
