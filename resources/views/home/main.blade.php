<style>
  .main-banner {
    background: linear-gradient(135deg, #fff4d8 0%, #e8f7ff 55%, #f5eaff 100%);
  }

  .main-banner h6 {
    color: #52718d;
  }

  .main-banner h2,
  .main-banner p {
    color: #34495e;
  }

  .main-banner .border-button a,
  .main-banner .main-button a {
    background-color: #69bfa7;
    border-color: #69bfa7;
    color: #fff;
  }

  .main-banner .border-button a:hover,
  .main-banner .main-button a:hover {
    background-color: #4a9d86;
    border-color: #4a9d86;
  }
</style>

  <!-- ***** Main Banner Area Start ***** -->
  <div class="main-banner">
    <div class="container">
      <div class="row">

        <div class="col-lg-6 align-self-center">
          <div class="header-text">
            <h6>{{ __('book.welcome_title') }}</h6>
            <h2>{{ __('book.borrow_books_easily') }}</h2>
            <p>{{ __('book.system_description') }}</p>
            <div class="buttons">
              <div class="border-button">
                <a href="{{url('explore')}}">{{ __('book.explore_top_books') }}</a>
              </div>
              <div class="main-button">
                <a href="#books">{{ __('book.borrow_now') }}</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <div class="">
            <div class="item">
              <img src="{{ asset('assets/images/banner.png') }}" alt="">
            </div>
            <div class="item">
              <img src="{{ asset('assets/images/banner2.png') }}" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ***** Main Banner Area End ***** -->