<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

  <head>

    @include('home.css')
    <style type="text/css">
      .filters ul li a.active {
        color: #fff;
        background-color: #5b8def;
        border-radius: 20px;
        padding: 8px 15px;
      }

      .search-form {
        max-width: 700px;
        margin: 0 auto;
      }

      .search-form .form-control {
        border-radius: 30px 0 0 30px;
        border: 1px solid #ddd;
        padding: 12px 20px;
        font-size: 16px;
      }

      .search-form .btn {
        border-radius: 0 30px 30px 0;
        background-color: #5b8def;
        border: none;
        font-weight: 500;
        transition: all 0.3s ease;
      }

      .search-form .btn:hover {
        background-color: #4775d1;
      }

      .search-form .form-control:focus {
        box-shadow: none;
        border-color: #5b8def;
      }

      .currently-market {
        background-color: #fffaf0;
        color: #334155;
        padding-bottom: 48px;
      }

      .currently-market .section-heading h2 {
        color: #34566f;
      }

      .currently-market .item {
        background: #fff;
        border: 1px solid #e7eef5;
        border-radius: 22px;
        box-shadow: 0 8px 24px rgba(67, 94, 120, 0.1);
      }

      .currently-market .item .right-content h4,
      .currently-market .item .right-content span,
      .currently-market .item .right-content h6 {
        color: #34495e;
      }

      .currently-market .filters ul li a.active {
        background-color: #69bfa7;
      }

      .search-form .btn {
        background-color: #69bfa7;
      }

      .search-form .btn:hover {
        background-color: #4a9d86;
      }
    </style>
  </head>

<body>

  <!-- ***** Header Area Start ***** -->
    @include('home.header')
  <!-- ***** Header Area End ***** -->

  @if(session()->has('message'))
    <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 z-3 w-auto" role="alert" style="z-index: 1055;">
        {{ session()->get('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="currently-market" x-data="catalogGrid">
    <div class="container">
      <div class="row">
        <div class="col-lg-6" style="margin-top: 100px;">
          <div class="section-heading">
            <div class="line-dec"></div>
            <h2>{{ __('book.items_currently_in_market') }}</h2>
          </div>
        </div>

        <div class="col-lg-6" style="margin-top: 100px;">
          <div class="filters catalog-controls">
            <ul>
              <li>
                <a href="{{ url('explore') }}" class="{{ request()->is('explore') ? 'active' : '' }}">{{ __('book.all_books') }}</a>
              </li>
              @foreach($category as $category)
              <li>
                <a href="{{ url('cat_search', $category->id) }}" class="{{ request()->is('cat_search/'.$category->id) ? 'active' : '' }}">{{ $category->cat_title }}</a>
              </li>
              @endforeach
            </ul>
            <label class="catalog-sort">
              <span>{{ __('book.sort_by') }}</span>
              <select aria-label="{{ __('book.sort_books') }}" x-model="sortBy" @change="setSort($event.target.value)">
                <option value="default">{{ __('book.default_order') }}</option>
                <option value="latest">{{ __('book.latest') }}</option>
                <option value="title-asc">{{ __('book.title_a_z') }}</option>
                <option value="title-desc">{{ __('book.title_z_a') }}</option>
                <option value="author-asc">{{ __('book.author_a_z') }}</option>
                <option value="quantity-desc">{{ __('book.available_quantity_high_to_low') }}</option>
              </select>
            </label>
          </div>
        </div>
    </div>

    <form action="{{ url('search') }}" method="GET" class="search-form mt-4 mb-5">
      @csrf
      <div class="input-group">
        <input 
          type="search" 
          name="search" 
          class="form-control form-control-lg shadow-sm" 
          placeholder="{{ __('book.search_placeholder') }}"
          aria-label="{{ __('book.search') }}"
        >
        <button class="btn btn-primary px-4" type="submit">
          <i class="fa fa-search me-1"></i> {{ __('book.search') }}
        </button>
      </div>
    </form>

    <div class="row">
      <div class="col-lg-12">
          <div class="catalog-grid" x-ref="grid">
          @foreach($data as $data)
            <div
              class="currently-market-item catalog-grid-item"
              data-original-index="{{ $loop->index }}"
              data-title="{{ $data->title }}"
              data-author="{{ $data->auther_name }}"
              data-quantity="{{ (int) $data->quantity }}"
              data-created-at="{{ $data->created_at ? $data->created_at->getTimestamp() : 0 }}"
            >
              <div class="item">
                <div class="left-image">
                  <img @if($data->book_image_url) src="{{ $data->book_image_url }}" @endif data-image-fallback="book" data-image-seed="{{ 'book-' . $data->id . '-' . $data->title }}" alt="{{ $data->title }}" loading="lazy" decoding="async" style="border-radius: 20px; min-width: 195px;">
                </div>
                <div class="right-content">
                  <h4>{{$data->title}}</h4>
                  <span class="author">
                    <img @if($data->author_image_url) src="{{ $data->author_image_url }}" @endif data-image-fallback="author" data-image-seed="{{ 'author-' . $data->auther_name }}" alt="{{ $data->auther_name }}" loading="lazy" decoding="async" style="max-width: 50px; border-radius: 50%;">
                    <h6>{{$data->auther_name}}</h6>
                  </span>
                  <div class="line-dec"></div>
                  <span class="bid">
                    {{ __('book.current_available') }}<br><strong>{{$data->quantity}}</strong><br>
                  </span>

                  <div class="text-button">
                    <a href="{{url('book_details', $data->id)}}">{{ __('book.view_book_details') }}</a>
                  </div>
                  </br>
                  <div class="">
                    @auth
                      <form method="POST" action="{{ route('borrow_books', $data->id) }}">
                        @csrf
                        <button class="btn btn-primary" type="submit">{{ __('book.apply_to_borrow') }}</button>
                      </form>
                    @else
                      <a class="btn btn-secondary disabled" href="#" title="{{ __('book.please_login_first') }}">{{ __('book.login_to_borrow') }}</a>
                    @endauth
                  </div>
                </div>
              </div>
            </div>
          @endforeach
          </div>
      </div>
    </div>
    </div>
  </div>


    @include('home.footer')

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

  <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
  <script src="{{ asset('assets/js/tabs.js') }}"></script>
  <script src="{{ asset('assets/js/popup.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}?v={{ filemtime(public_path('assets/js/custom.js')) }}"></script>
  @livewireScripts

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const alert = document.querySelector('.alert');
      if (alert) {
        setTimeout(() => {
          const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
          bsAlert.close();
        }, 5000);
      }
    });
  </script>

  </body>
</html>