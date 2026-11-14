<?php

namespace App\Livewire\Profile;

use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Contracts\View\View;
use Laravel\Jetstream\Http\Livewire\LogoutOtherBrowserSessionsForm;

class BrowserSessions extends LogoutOtherBrowserSessionsForm
{
    public bool $sessionsLoggedOut = false;

    public function confirmLogout(): void
    {
        $this->sessionsLoggedOut = false;

        parent::confirmLogout();
    }

    public function logoutOtherBrowserSessions(StatefulGuard $guard): void
    {
        parent::logoutOtherBrowserSessions($guard);

        if (config('session.driver') === 'database') {
            $this->sessionsLoggedOut = true;
        }
    }

    public function render(): View
    {
        return view('admin.profile.browser-sessions');
    }
}
