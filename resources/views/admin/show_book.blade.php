<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('admin.css')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
      integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
      crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
      .card {
        background: #2f333e;
        border: none;
        border-radius: 8px;
        color: #fff;
      }

      .card-header {
        border-bottom: 1px solid rgba(255,255,255,0.1);
      }

      .table {
        color: #fff;
        margin-top: 20px;
      }

      .table th {
        background-color: #3b4252;
        color: #fff;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
      }

      .table td {
        vertical-align: middle;
        text-align: center;
        color: #ddd;
      }

      .table img {
        border-radius: 8px;
        object-fit: cover;
      }

      .img_auther {
        width: 70px;
        height: 70px;
        border-radius: 50%;
      }

      .img_book {
        width: 80px;
        height: auto;
      }

      .btn {
        padding: 5px 10px;
        font-size: 14px;
      }

      .alert {
        margin-bottom: 20px;
      }
    </style>
  </head>

  <body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
      @include('admin.sidebar')

      <div class="page-content">
        <div class="container-fluid py-4">

          {{-- Flash Message --}}
          @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session()->get('message') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('Close') }}">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          {{-- Book Table --}}
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0">{{ __('All Books') }}</h4>
              <div>
                <a href="{{ url('add_book') }}" class="btn btn-primary btn-sm">+ {{ __('Add New Book') }}</a>
                <a href="{{ route('generateAllQrPdf') }}" class="btn btn-danger btn-sm ml-2">📄 {{ __('Download All QR') }}</a>
              </div>
            </div>

            <div class="card-body table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead>
                  <tr>
                    <th>{{ __('Book Title') }}</th>
                    <th>{{ __('Author Name') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Quantity') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('Category') }}</th>
                    <th>{{ __('Author Image') }}</th>
                    <th>{{ __('Book Image') }}</th>
                    <th>{{ __('QR Code') }}</th>
                    <th>{{ __('Actions') }}</th>
                  </tr>
                </thead>

                <tbody>
                  @foreach($book as $b)
                    <tr>
                      <td>{{ $b->title }}</td>
                      <td>{{ $b->auther_name }}</td>
                      <td>Rp{{ number_format($b->price, 0, ',', '.') }}</td>
                      <td>{{ $b->quantity }}</td>
                      <td style="max-width: 250px; white-space: normal;">{{ Str::limit($b->description, 100) }}</td>
                      <td>{{ $b->category->cat_title ?? '-' }}</td>

                      <td>
                        <img class="img_auther" @if($b->author_image_url) src="{{ $b->author_image_url }}" @endif data-image-fallback="author" data-image-seed="{{ 'author-' . $b->auther_name }}" alt="{{ $b->auther_name }}" loading="lazy" decoding="async">
                      </td>

                      <td>
                        <img class="img_book" @if($b->book_image_url) src="{{ $b->book_image_url }}" @endif data-image-fallback="book" data-image-seed="{{ 'book-' . $b->id . '-' . $b->title }}" alt="{{ $b->title }}" loading="lazy" decoding="async">
                      </td>

                      <td>
                        <img src="data:image/png;base64,{{ $b->qr_base64 }}" 
                             alt="{{ __('QR Code') }}"
                             style="width:80px; border:2px solid #444; background:#fff; border-radius:6px; padding:4px;">
                        <p class="mt-2 text-light"><strong>{{ $b->book_code }}</strong></p>
                        <a href="{{ url('download-qr/' . $b->id) }}" class="btn btn-secondary btn-sm mt-2">{{ __('Download QR') }}</a>
                      </td>

                      <td>
                        <a href="{{ url('edit_book', $b->id) }}" class="btn btn-info btn-sm">{{ __('Edit') }}</a>
                        <a href="{{ url('book_delete', $b->id) }}" onclick="confirmation(event)" data-confirm-title="{{ __('Are you sure?') }}" data-confirm-text="{{ __('Once deleted, this book record cannot be recovered!') }}" class="btn btn-danger btn-sm">{{ __('Delete') }}</a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>

      @include('admin.footer')
    </div>

    <script>
      function confirmation(ev) {
        ev.preventDefault();
        var deleteLink = ev.currentTarget;
        var urlToRedirect = deleteLink.getAttribute('href');

        swal({
          title: deleteLink.dataset.confirmTitle,
          text: deleteLink.dataset.confirmText,
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            window.location.href = urlToRedirect;
          }
        });
      }
    </script>
  </body>
</html>
