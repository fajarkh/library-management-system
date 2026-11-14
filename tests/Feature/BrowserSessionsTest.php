<?php

namespace Tests\Feature;

use App\Livewire\Profile\BrowserSessions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BrowserSessionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_other_browser_sessions_can_be_logged_out(): void
    {
        $this->actingAs($user = User::factory()->create());

        Livewire::test(BrowserSessions::class)
            ->set('password', 'password')
            ->call('logoutOtherBrowserSessions')
            ->assertSuccessful();
    }

    public function test_browser_session_management_uses_the_custom_profile_view(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(BrowserSessions::class)
            ->assertSee(__('Browser Sessions'))
            ->assertSee(__('Session management is unavailable with the current app configuration.'));
    }
}
