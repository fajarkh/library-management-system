<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  @include('home.css')

  <style type="text/css">
    .title {
        color: #34566f;
        padding: 10px 0;
        font-size: 34px;
        font-weight: bold;
        text-align: center;
    }

    .history-table {
        height: 60vh;
        min-height: 45vh;
        max-height: 60vh;
        margin: 24px auto 15px;
        background-color: #fff;
        color: #334155;
        border: 1px solid #e7eef5;
        border-radius: 18px;
        overflow: auto;
        box-shadow: 0 8px 24px rgba(67, 94, 120, 0.1);
    }

    .table-filters {
        gap: 10px;
        margin-top: 15px;
    }

    .table-filters .form-group {
        margin-bottom: 0;
    }

    .history-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th, .history-table td {
        padding: 15px;
        text-align: center;
    }

    .history-table th {
        background-color: #c9eee4;
        color: #244b4a;
        font-size: 16px;
        font-weight: 600;
    }

    .history-table td {
        background-color: #fff;
        border-top: 1px solid #edf2f7;
        font-size: 15px;
    }

    .history-table tbody tr:nth-child(even) td {
        background-color: #f5f9ff;
    }

    .img_book {
        width: 80px;
        height: auto;
        border-radius: 5px;
        border: 1px solid #dce8f1;
    }

    @media screen and (max-width: 768px) {
        .history-table table, .history-table thead, .history-table tbody, .history-table th, .history-table td, .history-table tr {
            display: block;
        }

        .history-table td {
            text-align: left;
            padding-left: 50%;
            position: relative;
        }

        .history-table td::before {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 45%;
            white-space: nowrap;
            font-weight: bold;
            color: #59748a;
        }

        .history-table td::before {
            content: attr(data-label);
        }
    }
  </style>
</head>

<body style="background-color: #fffaf0; color: #334155;">

  <div class="page-wrapper" style="min-height: 100vh; display: flex; flex-direction: column;">
  <!-- ***** Header Area Start ***** -->
  @include('home.header')
  <!-- ***** Header Area End ***** -->

  @if(session()->has('message'))
    <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 z-3 w-auto" role="alert" style="z-index: 1055;">
        {{ session()->get('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="currently-market" style="flex: 1;">
    <div class="container">
      <div class="row">
        <h1 class="title">{{ __('book.my_borrow_history') }}</h1>

        @include('components.table-filters', [
          'filterFields' => [
            'book_title' => __('book.book_name'),
            'author' => __('book.author_name'),
            'status' => __('book.book_status'),
          ],
          'searchPlaceholder' => __('book.search_borrow_history'),
        ])

        <div class="table-responsive history-table">
          <table>
            <thead>
              <tr>
                <th>{{ __('book.book_name') }}</th>
                <th>{{ __('book.author_name') }}</th>
                <th>{{ __('book.book_status') }}</th>
                <th>{{ __('book.image') }}</th>
                <th>{{ __('book.cancel_request') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse($data as $borrow)
              <tr>
                <td data-label="{{ __('book.book_name') }}">{{ $borrow->book->title ?? '-' }}</td>
                <td data-label="{{ __('book.author_name') }}">{{ $borrow->book->auther_name ?? '-' }}</td>
                <td data-label="{{ __('book.book_status') }}">{{ __($borrow->status) }}</td>
                <td data-label="{{ __('book.image') }}">
                  @if($borrow->book)
                    <img class="img_book" @if($borrow->book->book_image_url) src="{{ $borrow->book->book_image_url }}" @endif data-image-fallback="book" data-image-seed="{{ 'book-' . $borrow->book->id . '-' . $borrow->book->title }}" alt="{{ $borrow->book->title }}" loading="lazy" decoding="async">
                  @else
                    <span>{{ __('book.no_image') }}</span>
                  @endif
                </td>
                <td data-label="{{ __('book.cancel_request') }}">
                  @if(in_array($borrow->status, ['Applied', 'Pending'], true))
                    <form method="POST" action="{{ route('cancel_req', $borrow->id) }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-warning">{{ __('general.cancel') }}</button>
                    </form>
                  @else
                    <span>{{ __('book.not_allowed') }}</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" style="padding: 20px; text-align: center;">{{ __('book.no_borrow_history_found') }}</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-center mb-5">
          {{ $data->links('pagination::bootstrap-4') }}
        </div>

      </div>
    </div>
  </div>

  @include('home.footer')
  </div>
  <!-- Scripts -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

  <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
  <script src="{{ asset('assets/js/tabs.js') }}"></script>
  <script src="{{ asset('assets/js/popup.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}?v={{ filemtime(public_path('assets/js/custom.js')) }}"></script>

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
