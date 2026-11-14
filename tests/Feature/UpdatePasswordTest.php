<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UpdatePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_update_route_is_disabled(): void
    {
        $this->actingAs($user = User::factory()->create());

        $this->put('/user/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertNotFound();

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_validation_is_not_available_when_password_updates_are_disabled(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/user/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertNotFound();
    }

    public function test_password_confirmation_is_not_available_when_password_updates_are_disabled(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/user/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'wrong-password',
        ])->assertNotFound();
    }
}
