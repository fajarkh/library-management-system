<form method="GET" action="{{ url()->current() }}" class="table-filters d-flex flex-wrap align-items-end">
  <div class="form-group">
    <label class="sr-only" for="table-search">{{ __('general.search') }}</label>
    <input
      type="search"
      name="search"
      id="table-search"
      class="form-control"
      value="{{ request('search') }}"
      placeholder="{{ $searchPlaceholder }}"
    >
  </div>

  @foreach($filterFields as $field => $label)
    <div class="form-group">
      <label class="sr-only" for="table-filter-{{ $field }}">{{ __('general.filter_column', ['column' => $label]) }}</label>
      <input
        type="search"
        name="filters[{{ $field }}]"
        id="table-filter-{{ $field }}"
        class="form-control"
        value="{{ request('filters.'.$field) }}"
        placeholder="{{ __('general.filter_column', ['column' => $label]) }}"
      >
    </div>
  @endforeach

  <div class="form-group">
    <label for="table-per-page">{{ __('general.rows_per_page') }}</label>
    <select name="per_page" id="table-per-page" class="form-control">
      @foreach([25, 50, 100] as $pageSize)
        <option value="{{ $pageSize }}" @selected((int) request('per_page', 25) === $pageSize)>{{ $pageSize }}</option>
      @endforeach
    </select>
  </div>

  <button type="submit" class="btn btn-primary">{{ __('general.apply_filters') }}</button>
  <a href="{{ url()->current() }}" class="btn btn-secondary">{{ __('general.reset') }}</a>
</form>
