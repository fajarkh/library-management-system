      <!-- Sidebar Navigation-->
      <nav id="sidebar">
        <!-- Sidebar Header-->
        <div class="sidebar-header d-flex align-items-center">
          <div class="avatar"><img src="{{ Auth::user()->profile_photo_path ? Auth::user()->profile_photo_url : '' }}" data-image-fallback="avatar" data-image-seed="{{ 'user-' . Auth::id() . '-' . Auth::user()->name }}" alt="{{ Auth::user()->name }}" class="img-fluid rounded-circle"></div>
          <div class="title">
            <h1 class="h5">E-Library</h1>
            <p>{{ __('admin.management_system') }}</p>
          </div>
        </div>
        <!-- Sidebar Navigation Menus--><span class="heading">{{ __('admin.main') }}</span>
        <ul class="list-unstyled">
          <li class="{{ Request::is('home') ? 'active' : '' }}">
            <a href="{{ url('/home') }}"> <i class="icon-home"></i>{{ __('general.home') }} </a>
          </li>
          <li class="{{ Request::is('category_page') ? 'active' : '' }}">
            <a href="{{url('category_page')}}"> <i class="icon-grid"></i>{{ __('admin.category') }} </a>
          </li>
          <li>
            <a href="#booksDropdown" data-toggle="collapse" aria-expanded="{{ Request::is('add_book') || Request::is('show_book') ? 'true' : 'false' }}"> <i class="icon-windows"></i>{{ __('admin.books') }} </a>
            <ul id="booksDropdown" class="collapse list-unstyled {{ Request::is('add_book') || Request::is('show_book') ? 'show' : '' }}">
              <li class="{{ Request::is('add_book') ? 'active' : '' }}">
                <a href="{{url('add_book')}}">{{ __('admin.add_books') }}</a>
              </li>
              <li class="{{ Request::is('show_book') ? 'active' : '' }}">
                <a href="{{url('show_book')}}">{{ __('admin.show_books') }}</a>
              </li>
            </ul>
          </li>
          <li class="{{ Request::is('borrow_request') ? 'active' : '' }}">
              <a href="{{url('borrow_request')}}"> <i class="icon-logout"></i>{{ __('admin.borrow_request') }}</a>
          </li>
        </ul><span class="heading">{{ __('admin.extras') }}</span>
          <li>
            <a href="#usersDropdown" data-toggle="collapse" aria-expanded="{{ Request::is('add_user') || Request::is('show_user') ? 'true' : 'false' }}"> <i class="icon-user"></i>{{ __('admin.users') }} </a>
            <ul id="usersDropdown" class="collapse list-unstyled {{ Request::is('add_user') || Request::is('show_user') ? 'show' : '' }}">
              <li class="{{ Request::is('add_user') ? 'active' : '' }}">
                <a href="{{ url('add_user') }}">{{ __('admin.add_user') }}</a>
              </li>
              <li class="{{ Request::is('show_user') ? 'active' : '' }}">
                <a href="{{ url('show_user') }}">{{ __('admin.show_users') }}</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="#guruDropdown" data-toggle="collapse" aria-expanded="{{ Request::is('add_guru') || Request::is('guru_page') || Request::is('edit_guru/*') ? 'true' : 'false' }}"> <i class="icon-user"></i>{{ __('admin.teachers') }} </a>
            <ul id="guruDropdown" class="collapse list-unstyled {{ Request::is('add_guru') || Request::is('guru_page') || Request::is('edit_guru/*') ? 'show' : '' }}">
              <li class="{{ Request::is('add_guru') ? 'active' : '' }}">
                <a href="{{ url('add_guru') }}">{{ __('admin.add_guru') }}</a>
              </li>
              <li class="{{ Request::is('guru_page') ? 'active' : '' }}">
                <a href="{{ url('guru_page') }}">{{ __('admin.show_guru') }}</a>
              </li>
            </ul>
          </li>
      </nav>
      
      <!-- Sidebar Navigation end-->