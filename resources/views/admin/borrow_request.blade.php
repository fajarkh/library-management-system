<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('admin.css')

    <style>
      .page-title {
        color: #fff;
        text-align: center;
        font-size: 36px;
        font-weight: 700;
        margin-top: 20px;
        margin-bottom: 30px;
      }

      .card {
        background: #2f333e;
        border: none;
        border-radius: 10px;
        padding: 25px;
        color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
      }

      th {
        background-color: #5e81ac;
        color: #fff;
        font-weight: 600;
        text-align: center;
      }

      td {
        text-align: center;
        vertical-align: middle;
      }

      .status {
        font-weight: 600;
        text-transform: capitalize;
      }

      .status.approved { color: #00b4d8; }
      .status.returned { color: #f1fa8c; }
      .status.rejected { color: #ff4b5c; }
      .status.applied  { color: #e0e0e0; }

      .img-book {
        width: 80px;
        height: auto;
        border-radius: 6px;
        border: 1px solid #555;
      }

      .btn {
        padding: 4px 12px;
        font-size: 14px;
      }

      .table > :not(caption) > * > * {
        background-color: transparent;
      }

      .table-vertical-scroll {
        height: 60vh;
        min-height: 45vh;
        max-height: 60vh;
        overflow: auto;
      }

      .table-filters {
        gap: 10px;
        padding: 15px;
      }

      .table-filters .form-group {
        margin-bottom: 0;
      }
    </style>
  </head>
  <body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
      @include('admin.sidebar')

      <div class="page-content">
        <div class="container-fluid">

          <h1 class="page-title">{{ __('Borrow Request') }}</h1>

          <div class="card">
            @include('components.table-filters', [
              'filterFields' => [
                'name' => __('User Name'),
                'email' => __('Email'),
                'phone' => __('Phone'),
                'book_title' => __('Book Title'),
                'quantity' => __('Quantity'),
                'status' => __('Status'),
              ],
              'searchPlaceholder' => __('Search borrow requests...'),
            ])
            <div class="table-responsive table-vertical-scroll">
              <table class="table table-hover align-middle">
                <thead>
                  <tr>
                    <th>{{ __('User Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('Book Title') }}</th>
                    <th>{{ __('Quantity') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Book Image') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($data as $req)
                  <tr>
                    <td>{{ $req->member->name ?? $req->user->name ?? '-' }}</td>
                    <td>{{ $req->member->user->email ?? $req->user->email ?? '-' }}</td>
                    <td>{{ $req->member->user->phone ?? $req->user->phone ?? '-' }}</td>
                    <td>{{ $req->book->title ?? '-' }}</td>
                    <td>{{ $req->book->quantity ?? '-' }}</td>

                    <td>
                      <span class="status 
                        @if($req->status == 'Approved') approved 
                        @elseif($req->status == 'Returned') returned 
                        @elseif($req->status == 'Rejected') rejected 
                        @else applied @endif">
                        {{ __($req->status) }}
                      </span>
                    </td>

                    <td>
                      @if($req->book)
                        <img @if($req->book->book_image_url) src="{{ $req->book->book_image_url }}" @endif data-image-fallback="book" data-image-seed="{{ 'book-' . $req->book->id . '-' . $req->book->title }}" alt="{{ $req->book->title }}" class="img-book" loading="lazy" decoding="async">
                      @endif
                    </td>

                    <td>
                      @if(in_array($req->status, ['Applied', 'Pending'], true))
                        <form method="POST" action="{{ route('approved_book', $req->id) }}" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-warning">{{ __('Approve') }}</button>
                        </form>
                        <form method="POST" action="{{ route('rejected_book', $req->id) }}" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-danger">{{ __('Reject') }}</button>
                        </form>
                      @elseif($req->status == 'Approved')
                        <form method="POST" action="{{ route('returned_book', $req->id) }}" class="d-inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-info">{{ __('Returned') }}</button>
                        </form>
                      @endif
                    </td>
                  </tr>
                  @empty
                    <tr>
                      <td colspan="8" class="text-center">{{ __('No borrow requests found.') }}</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="p-3">
              {{ $data->links('pagination::bootstrap-4') }}
            </div>
          </div>

        </div>
      </div>

      @include('admin.footer')
    </div>
  </body>
</html>
