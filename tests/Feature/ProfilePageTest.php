<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_available_to_admins(): void
    {
        $this->actingAs(User::factory()->create(['usertype' => 'admin']));

        $this->get('/profile')
            ->assertOk()
            ->assertSee(__('My Profile'))
            ->assertSee(__('Browser Sessions'))
            ->assertDontSee('Chart.min.js')
            ->assertDontSee('charts-home.js')
            ->assertSee(route('profile.show'), false);
    }

    public function test_profile_page_requires_authentication(): void
    {
        $this->get('/profile')
            ->assertRedirect('/login');
    }

    public function test_profile_page_is_not_available_to_non_admin_users(): void
    {
        $this->actingAs(User::factory()->create(['usertype' => 'user']));

        $this->get('/profile')->assertForbidden();
    }

    public function test_jetstream_profile_url_is_no_longer_registered(): void
    {
        $this->get('/user/profile')->assertNotFound();
    }
}
