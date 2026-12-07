  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="{{ Auth::check() ? url('/home') : url('/') }}" class="logo w-100">
                        <img class="w-100" src="{{ asset('images/logo.png') }}"  alt="">
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                        <li><a href="{{ Auth::check() ? url('/home') : url('/') }}" class="{{ request()->is('/') || request()->is('home') ? 'active' : '' }}">{{ __('general.home') }}</a></li>
                        <li><a href="{{url('explore')}}" class="{{ request()->is('explore') ? 'active' : '' }}">{{ __('general.explore') }}</a></li>
                        <li><a href="#categories" class="{{ request()->is('categories') ? 'active' : '' }}">{{ __('general.categories') }}</a></li>

                      @if (Route::has('login'))
                      
                          @auth
                            <li>
                                <a href="{{ url('book_history') }}" class="{{ request()->is('book_history') ? 'active' : '' }}">{{ __('book.my_history') }}</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                  {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="userDropdown">

                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">{{ __('general.logout') }}</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                          @else
                              <li><a href="{{ route('login') }}" class="{{ request()->is('login') ? 'active' : '' }}">{{ __('general.log_in') }}</a></li>
                              {{-- @if (Route::has('register'))
                                  <li><a href="{{ route('register') }}" class="{{ request()->is('register') ? 'active' : '' }}">{{ __('general.register') }}</a></li>
                              @endif --}}
                          @endauth
                      @endif

                        <li class="language-switcher-item">@include('components.language-switcher')</li>
                    </ul>
                    <a class='menu-trigger'>
                        <span>{{ __('general.menu') }}</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->
