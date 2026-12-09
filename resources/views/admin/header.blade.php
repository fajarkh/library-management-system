    <header class="header">   
      <nav class="navbar navbar-expand-lg">
        <div class="search-panel">
          <div class="search-inner d-flex align-items-center justify-content-center">
            <div class="close-btn">{{ __('general.close') }} <i class="fa fa-close"></i></div>
            <form id="searchForm" action="{{ url('show_user') }}">
              <div class="form-group">
                <input type="search" name="search" placeholder="{{ __('admin.search_user_name_or_email') }}" value="{{ request('search') }}">
                <button type="submit" class="submit">{{ __('general.search') }}</button>
              </div>
            </form>
          </div>
        </div>
        <div class="container-fluid d-flex align-items-center justify-content-between">
          <div class="navbar-header">
            <!-- Navbar Header--><a href="{{ url('/home') }}" class="navbar-brand">
              <div class="brand-text brand-big visible text-uppercase"><strong class="text-primary">E-</strong><strong>Library</strong></div>
              <div class="brand-text brand-sm"><strong class="text-primary">E</strong><strong>L</strong></div></a>
            <!-- Sidebar Toggle Btn-->
            <button class="sidebar-toggle"><i class="fa fa-long-arrow-left"></i></button>
          </div>
          <div class="right-menu list-inline no-margin-bottom">
            <div class="list-inline-item">@include('components.language-switcher')</div>
            <div class="list-inline-item"><a href="#" class="search-open nav-link"><i class="icon-magnifying-glass-browser"></i></a></div>
            <!-- Log out               -->
            <div class="list-inline-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-user"></i> {{ Auth::user()->name }}
              </a>
              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminDropdown">
                  <a class="dropdown-item" href="{{ route('profile.show') }}">
                      <i class="fa fa-user-circle"></i> {{ __('general.profile') }}
                  </a>
                  <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="dropdown-item text-danger">
                          <i class="fa fa-sign-out"></i> {{ __('general.logout') }}
                      </button>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </nav>
    </header>
