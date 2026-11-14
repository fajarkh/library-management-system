<?php

namespace Tests\Feature;

use Tests\TestCase;

class ValidationLocaleTest extends TestCase
{
    public function test_locale_selection_is_saved_in_the_session(): void
    {
        $response = $this->from('/login')->post('/locale', [
            'locale' => 'en',
        ]);

        $response
            ->assertRedirect('/login')
            ->assertSessionHas('locale', 'en');
    }

    public function test_validation_errors_follow_the_english_session_locale(): void
    {
        $response = $this->withSession(['locale' => 'en'])
            ->from('/login')
            ->post('/login', []);

        $response->assertSessionHasErrors([
            'email' => 'The email address field is required.',
        ]);
    }

    public function test_validation_errors_follow_the_indonesian_session_locale(): void
    {
        $response = $this->withSession(['locale' => 'id'])
            ->from('/login')
            ->post('/login', []);

        $response->assertSessionHasErrors([
            'email' => 'Bagian email wajib diisi.',
        ]);
    }
}
