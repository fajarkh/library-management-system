<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_deletion_is_not_offered_on_the_profile_page(): void
    {
        $this->actingAs(User::factory()->create(['usertype' => 'admin']));

        $this->get(route('profile.show'))
            ->assertOk()
            ->assertDontSee(__('Delete Account'));
    }

    public function test_profile_page_does_not_offer_profile_editing_or_password_changes(): void
    {
        $this->actingAs(User::factory()->create(['usertype' => 'admin']));

        $this->get(route('profile.show'))
            ->assertOk()
            ->assertDontSee(__('Update Profile Information'))
            ->assertDontSee(__('Update Password'));
    }
}
