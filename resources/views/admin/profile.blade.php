<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('admin.css', ['title' => __('admin.my_profile')])
    @livewireStyles
    <style>
      .profile-page {
        min-height: 100vh;
        background: #f3f8ff;
      }

      .profile-page .page-header {
        background: linear-gradient(120deg, #dff4ff, #fff2d6);
      }

      .profile-page .page-header h2 {
        color: #23395b;
        font-size: 30px;
        font-weight: 700;
      }

      .profile-content {
        margin: 0 auto;
        max-width: 1050px;
        padding: 28px 20px 48px;
      }

      .profile-card {
        background: #fff;
        border: 1px solid #e3ebf5;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(35, 57, 91, .08);
        margin-bottom: 22px;
        padding: 26px;
      }

      .profile-welcome {
        background: #fff8df;
        border-color: #f5df9d;
      }

      .profile-card h3 {
        color: #23395b;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 10px;
      }

      .profile-card p,
      .profile-detail span {
        color: #4a5870;
        font-size: 17px;
        line-height: 1.6;
      }

      .profile-welcome-icon {
        align-items: center;
        background: #fff;
        border-radius: 50%;
        color: #db9d24;
        display: flex;
        font-size: 30px;
        height: 58px;
        justify-content: center;
        margin-bottom: 14px;
        width: 58px;
      }

      .profile-details {
        display: grid;
        gap: 18px;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      }

      .profile-detail {
        background: #f5f9ff;
        border-radius: 12px;
        padding: 16px;
      }

      .profile-detail strong {
        color: #23395b;
        display: block;
        font-size: 16px;
        margin-bottom: 6px;
      }

      .profile-detail span {
        overflow-wrap: anywhere;
      }

      @media (max-width: 575px) {
        .profile-content {
          padding: 20px 14px 36px;
        }

        .profile-card {
          padding: 20px;
        }

        .profile-page .page-header h2 {
          font-size: 26px;
        }
      }
    </style>
  </head>
  <body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
      @include('admin.sidebar')
      <div class="page-content profile-page">
        <div class="page-header">
          <div class="container-fluid">
            <h2>{{ __('admin.my_profile') }}</h2>
          </div>
        </div>

        <main class="profile-content">
          <section class="profile-card profile-welcome" aria-labelledby="profile-welcome-title">
            <div class="profile-welcome-icon" aria-hidden="true">
              <i class="fa fa-smile-o"></i>
            </div>
            <h3 id="profile-welcome-title">{{ __('admin.hello') }}, {{ Auth::user()->name }}!</h3>
            <p class="mb-0">{{ __('admin.here_you_can_see_your_account') }}</p>
          </section>

          <section class="profile-card" aria-labelledby="profile-details-title">
            <h3 id="profile-details-title">{{ __('admin.your_account_details') }}</h3>
            <div class="profile-details">
              <div class="profile-detail">
                <strong>{{ __('admin.account_name') }}</strong>
                <span>{{ Auth::user()->name }}</span>
              </div>
              <div class="profile-detail">
                <strong>{{ __('admin.email_address') }}</strong>
                <span>{{ Auth::user()->email }}</span>
              </div>
            </div>
          </section>

          @livewire(\App\Livewire\Profile\BrowserSessions::class)
        </main>
      </div>
      @include('admin.footer')
    </div>
    @livewireScripts
  </body>
</html>
