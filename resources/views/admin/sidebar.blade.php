      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="{{ Auth::user()->profile_photo_path ? Auth::user()->profile_photo_url : '' }}" data-image-fallback="avatar" data-image-seed="{{ 'user-' . Auth::id() . '-' . Auth::user()->name }}" alt="{{ Auth::user()->name }}" class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">E-Library</h1>
            <p>{{ __('Management System') }}</p>
          </div>
        </div>
        <!-- Sidebar Navigation Menus--><span class="heading">{{ __('Main') }}</span>
        <ul class="list-unstyled">
          <li class="{{ Request::is('home') ? 'active' : '' }}">
            <a href="{{ url('/home') }}"> <i class="icon-home"></i>{{ __('Home') }} </a>
          </li>
          <li class="{{ Request::is('category_page') ? 'active' : '' }}">
            <a href="{{url('category_page')}}"> <i class="icon-grid"></i>{{ __('Category') }} </a>
          </li>
          <li>
            <a href="#booksDropdown" data-toggle="collapse" aria-expanded="{{ Request::is('add_book') || Request::is('show_book') ? 'true' : 'false' }}"> <i class="icon-windows"></i>{{ __('Books') }} </a>
            <ul id="booksDropdown" class="collapse list-unstyled {{ Request::is('add_book') || Request::is('show_book') ? 'show' : '' }}">
              <li class="{{ Request::is('add_book') ? 'active' : '' }}">
                <a href="{{url('add_book')}}">{{ __('Add Books') }}</a>
              </li>
              <li class="{{ Request::is('show_book') ? 'active' : '' }}">
                <a href="{{url('show_book')}}">{{ __('Show Books') }}</a>
              </li>
            </ul>
          </li>
          <li class="{{ Request::is('borrow_request') ? 'active' : '' }}">
              <a href="{{url('borrow_request')}}"> <i class="icon-logout"></i>{{ __('Borrow Request') }}</a>
          </li>
        </ul><span class="heading">{{ __('Extras') }}</span>
          <li>
            <a href="#usersDropdown" data-toggle="collapse" aria-expanded="{{ Request::is('add_user') || Request::is('show_user') ? 'true' : 'false' }}"> <i class="icon-user"></i>{{ __('Users') }} </a>
            <ul id="usersDropdown" class="collapse list-unstyled {{ Request::is('add_user') || Request::is('show_user') ? 'show' : '' }}">
              <li class="{{ Request::is('add_user') ? 'active' : '' }}">
                <a href="{{ url('add_user') }}">{{ __('Add User') }}</a>
              </li>
              <li class="{{ Request::is('show_user') ? 'active' : '' }}">
                <a href="{{ url('show_user') }}">{{ __('Show Users') }}</a>
              </li>
            </ul>
          </li>
      </nav>
      
      <!-- Sidebar Navigation end-->