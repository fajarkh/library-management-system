<section class="profile-card profile-sessions" aria-labelledby="browser-sessions-title">
  <div class="profile-session-heading">
    <div class="profile-session-icon" aria-hidden="true">
      <i class="fa fa-laptop"></i>
    </div>
    <div>
      <h3 id="browser-sessions-title">{{ __('auth.browser_sessions') }}</h3>
      <p>{{ __('auth.manage_and_log_out_your_active_sessions') }}</p>
    </div>
  </div>

  @if (config('session.driver') !== 'database')
    <div class="alert alert-info mb-0" role="status">
      {{ __('auth.session_management_unavailable') }}
    </div>
  @else
    @if ($sessionsLoggedOut)
      <div class="alert alert-success" role="status">
        {{ __('auth.other_devices_have_been_signed_out') }}
      </div>
    @endif

    @if (count($this->sessions) > 0)
      <div class="profile-session-list">
        @foreach ($this->sessions as $session)
          <div class="profile-session-item" wire:key="browser-session-{{ $loop->index }}">
            <div class="profile-session-device-icon" aria-hidden="true">
              <i class="fa {{ $session->agent->isDesktop() ? 'fa-desktop' : 'fa-mobile' }}"></i>
            </div>
            <div class="profile-session-info">
              <strong>
                {{ $session->agent->platform() ?: __('auth.unknown') }}
                <span aria-hidden="true">&middot;</span>
                {{ $session->agent->browser() ?: __('auth.unknown') }}
              </strong>
              <span>
                @if ($session->is_current_device)
                  {{ __('auth.this_device') }}
                @else
                  {{ __('auth.last_active') }} {{ $session->last_active }}
                @endif
              </span>
            </div>
            @if ($session->is_current_device)
              <span class="profile-current-badge">{{ __('auth.this_device') }}</span>
            @endif
          </div>
        @endforeach
      </div>
    @else
      <p>{{ __('auth.no_browser_sessions_were_found') }}</p>
    @endif

    <button
      type="button"
      class="btn btn-warning btn-lg profile-session-button"
      wire:click="confirmLogout"
      wire:loading.attr="disabled"
    >
      <i class="fa fa-sign-out" aria-hidden="true"></i>
      {{ __('auth.log_out_other_browser_sessions') }}
    </button>

    @if ($confirmingLogout)
      <div class="profile-modal" role="dialog" aria-modal="true" aria-labelledby="logout-sessions-title">
        <button
          type="button"
          class="profile-modal-backdrop"
          aria-label="{{ __('general.cancel') }}"
          wire:click="$set('confirmingLogout', false)"
        ></button>
        <div class="profile-modal-card">
          <h3 id="logout-sessions-title">{{ __('auth.log_out_other_browser_sessions') }}</h3>
          <p>{{ __('auth.enter_your_password_to_safely_sign_out') }}</p>

          <label for="session-password">{{ __('auth.current_password') }}</label>
          <input
            id="session-password"
            class="form-control form-control-lg"
            type="password"
            autocomplete="current-password"
            wire:model="password"
            wire:keydown.enter="logoutOtherBrowserSessions"
          >
          @error('password')
            <p class="profile-password-error" role="alert">{{ $message }}</p>
          @enderror

          <div class="profile-modal-actions">
            <button
              type="button"
              class="btn btn-outline-secondary btn-lg"
              wire:click="$toggle('confirmingLogout')"
              wire:loading.attr="disabled"
            >
              {{ __('general.cancel') }}
            </button>
            <button
              type="button"
              class="btn btn-warning btn-lg"
              wire:click="logoutOtherBrowserSessions"
              wire:loading.attr="disabled"
            >
              {{ __('auth.confirm_and_sign_out') }}
            </button>
          </div>
        </div>
      </div>
    @endif
  @endif

  <style>
    .profile-session-heading {
      align-items: flex-start;
      display: flex;
      gap: 16px;
      margin-bottom: 22px;
    }

    .profile-session-heading p {
      margin: 0;
    }

    .profile-session-icon,
    .profile-session-device-icon {
      align-items: center;
      background: #e8f5ff;
      border-radius: 14px;
      color: #2879a8;
      display: flex;
      flex: 0 0 52px;
      font-size: 22px;
      height: 52px;
      justify-content: center;
    }

    .profile-session-list {
      display: grid;
      gap: 12px;
      margin-bottom: 22px;
    }

    .profile-session-item {
      align-items: center;
      background: #f5f9ff;
      border: 1px solid #e3ebf5;
      border-radius: 14px;
      display: flex;
      gap: 14px;
      padding: 14px;
    }

    .profile-session-info {
      display: grid;
      flex: 1;
      gap: 4px;
      min-width: 0;
    }

    .profile-session-info strong {
      color: #23395b;
      font-size: 16px;
      overflow-wrap: anywhere;
    }

    .profile-session-info span {
      color: #4a5870;
      font-size: 15px;
    }

    .profile-current-badge {
      background: #dff5e8;
      border-radius: 20px;
      color: #236742;
      font-size: 14px;
      font-weight: 700;
      padding: 7px 12px;
      white-space: nowrap;
    }

    .profile-session-button {
      border-radius: 12px;
      font-size: 17px;
      font-weight: 700;
      min-height: 52px;
      white-space: normal;
    }

    .profile-modal {
      align-items: center;
      display: flex;
      inset: 0;
      justify-content: center;
      padding: 20px;
      position: fixed;
      z-index: 2050;
    }

    .profile-modal-backdrop {
      background: rgba(25, 39, 61, .65);
      border: 0;
      inset: 0;
      position: absolute;
      width: 100%;
    }

    .profile-modal-card {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 16px 48px rgba(20, 35, 57, .25);
      max-width: 520px;
      padding: 28px;
      position: relative;
      width: 100%;
    }

    .profile-modal-card label {
      color: #23395b;
      display: block;
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .profile-modal-card .form-control {
      min-height: 52px;
    }

    .profile-modal-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: flex-end;
      margin-top: 20px;
    }

    .profile-password-error {
      color: #a12525 !important;
      font-size: 15px !important;
      margin: 8px 0 0;
    }

    @media (max-width: 575px) {
      .profile-session-heading {
        gap: 12px;
      }

      .profile-session-item {
        align-items: flex-start;
      }

      .profile-current-badge {
        display: none;
      }

      .profile-modal-card {
        padding: 22px;
      }
    }
  </style>
</section>
