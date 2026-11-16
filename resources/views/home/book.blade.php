  <div id="books" class="currently-market" x-data="catalogGrid">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <div class="line-dec"></div>
            <h2>{{ __('book.items_currently_in_market') }}</h2>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="filters catalog-controls">
            <ul>
              <li :class="{ active: activeFilter === 'all' }">
                <button type="button" :aria-pressed="activeFilter === 'all'" @click="setFilter('all')">{{ __('book.all_books') }}</button>
              </li>
              <li :class="{ active: activeFilter === 'popular' }">
                <button type="button" :aria-pressed="activeFilter === 'popular'" @click="setFilter('popular')">{{ __('book.popular') }}</button>
              </li>
              <li :class="{ active: activeFilter === 'latest' }">
                <button type="button" :aria-pressed="activeFilter === 'latest'" @click="setFilter('latest')">{{ __('book.latest') }}</button>
              </li>
            </ul>
            <label class="catalog-sort">
              <span>{{ __('book.sort_by') }}</span>
              <select aria-label="{{ __('book.sort_books') }}" x-model="sortBy" @change="setSort($event.target.value)">
                <option value="default">{{ __('book.default_order') }}</option>
                <option value="latest">{{ __('book.latest') }}</option>
                <option value="popular">{{ __('book.most_borrowed') }}</option>
                <option value="title-asc">{{ __('book.title_a_z') }}</option>
                <option value="title-desc">{{ __('book.title_z_a') }}</option>
                <option value="author-asc">{{ __('book.author_a_z') }}</option>
                <option value="quantity-desc">{{ __('book.available_quantity_high_to_low') }}</option>
              </select>
            </label>
          </div>
        </div>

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
              data-popular-count="{{ (int) $data->popular_borrows_count }}"
              x-show="matchesFilter($el)"
              x-transition.opacity.duration.200ms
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
