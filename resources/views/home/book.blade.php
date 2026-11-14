  <div id="books" class="currently-market">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <div class="line-dec"></div>
            <h2>{{ __('Items Currently In The Market.') }}</h2>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="filters">
            <ul>
              <li data-filter="*" class="active">{{ __('All Books') }}</li>
              <li data-filter=".msc">{{ __('Popular') }}</li>
              <li data-filter=".dig">{{ __('Latest') }}</li>
              
            </ul>
          </div>
        </div>

        <div class="col-lg-12">
          <div class="row grid">

          @foreach($data as $data)

            <div class="col-lg-6 currently-market-item all msc">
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
                    {{ __('Current Available') }}<br><strong>{{$data->quantity}}</strong><br>
                  </span>

                  <div class="text-button">
                    <a href="{{url('book_details', $data->id)}}">{{ __('View Book Details') }}</a>
                  </div>
                  </br>
                  <div class="">
                    @auth
                      <form method="POST" action="{{ route('borrow_books', $data->id) }}">
                        @csrf
                        <button class="btn btn-primary" type="submit">{{ __('Apply to Borrow') }}</button>
                      </form>
                    @else
                      <a class="btn btn-secondary disabled" href="#" title="{{ __('Please login first') }}">{{ __('Login to Borrow') }}</a>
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
