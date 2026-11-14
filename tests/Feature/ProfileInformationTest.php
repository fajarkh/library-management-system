<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_profile_information_is_available(): void
    {
        $this->actingAs($user = User::factory()->create(['usertype' => 'admin']));

        $this->get(route('profile.show'))
            ->assertOk()
            ->assertSeeText($user->name)
            ->assertSeeText($user->email);
    }

    public function test_admin_avatar_uses_a_local_fallback_when_no_photo_is_uploaded(): void
    {
        $this->actingAs($user = User::factory()->create());

        $sidebar = view('admin.sidebar')->render();

        $this->assertStringContainsString('data-image-fallback="avatar"', $sidebar);
        $this->assertStringContainsString('data-image-seed="user-'.$user->id.'-'.$user->name.'"', $sidebar);
        $this->assertStringContainsString('src=""', $sidebar);
        $this->assertStringNotContainsString('ui-avatars.com', $sidebar);
    }

    public function test_profile_information_update_route_is_disabled(): void
    {
        $this->actingAs($user = User::factory()->create());
        $name = $user->name;
        $email = $user->email;

        $this->put('/user/profile-information', [
            'name' => 'Test Name',
            'email' => 'test@example.com',
        ])->assertNotFound();

        $this->assertSame($name, $user->fresh()->name);
        $this->assertSame($email, $user->fresh()->email);
    }
}
