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
        <div class="container-fluid py-4">

          {{-- Flash Message --}}
          @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session()->get('message') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('general.close') }}">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          {{-- Book Table --}}
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
              <h4 class="mb-0">{{ __('admin.all_books') }}</h4>
              <div>
                <a href="{{ url('add_book') }}" class="btn btn-primary btn-sm">+ {{ __('admin.add_new_book') }}</a>
                <a href="{{ route('generateAllQrPdf') }}" class="btn btn-danger btn-sm ml-2">📄 {{ __('admin.download_all_qr') }}</a>
                <button type="button" class="btn btn-warning btn-sm ml-2" data-toggle="modal" data-target="#importModal">{{ __('admin.import_books') }}</button>
              </div>
            </div>

            @include('components.table-filters', [
              'filterFields' => [
                'title' => __('admin.book_title'),
                'author' => __('admin.author_name'),
                'price' => __('admin.price'),
                'quantity' => __('admin.quantity'),
                'description' => __('admin.description'),
                'category' => __('admin.category'),
                'code' => __('admin.book_code'),
              ],
              'searchPlaceholder' => __('admin.search_books'),
            ])

            <div class="card-body">
              <div class="table-responsive table-vertical-scroll">
                <table class="table table-bordered table-hover align-middle">
                <thead>
                  <tr>
                    <th>{{ __('Book Title') }}</th>
                    <th>{{ __('Author Name') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Quantity') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('admin.category') }}</th>
                    <th>{{ __('admin.author_image') }}</th>
                    <th>{{ __('admin.book_image') }}</th>
                    <th>{{ __('admin.qr_code') }}</th>
                    <th>{{ __('admin.action') }}</th>
                  </tr>
                </thead>

                <tbody>
                  @forelse($book as $b)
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
                             alt="{{ __('admin.qr_code') }}"
                             style="width:80px; border:2px solid #444; background:#fff; border-radius:6px; padding:4px;">
                        <p class="mt-2 text-light"><strong>{{ $b->book_code }}</strong></p>
                        <a href="{{ url('download-qr/' . $b->id) }}" class="btn btn-secondary btn-sm mt-2">{{ __('admin.download_qr') }}</a>
                      </td>

                      <td>
                        <a href="{{ url('edit_book', $b->id) }}" class="btn btn-info btn-sm">{{ __('admin.edit') }}</a>
                        <a href="{{ url('book_delete', $b->id) }}" onclick="confirmation(event)" data-confirm-title="{{ __('admin.are_you_sure') }}" data-confirm-text="{{ __('admin.once_deleted_book_cannot_recover') }}" class="btn btn-danger btn-sm">{{ __('admin.delete') }}</a>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="10" class="text-center">{{ __('admin.no_books_found') }}</td>
                    </tr>
                  @endforelse
                </tbody>
                </table>
              </div>
              <div class="pt-3">
                {{ $book->links('pagination::bootstrap-4') }}
              </div>
            </div>
          </div>

          {{-- Import Modal --}}
          <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content" style="background: #2f333e; color: #fff;">
                <div class="modal-header">
                  <h5 class="modal-title" id="importModalLabel">{{ __('admin.import_books') }}</h5>
                  <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form action="{{ route('importBooks') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label for="import_file">{{ __('admin.select_excel_file') }}</label>
                      <input type="file" class="form-control-file" id="import_file" name="file" accept=".xlsx,.xls,.csv" required>
                      <small class="form-text text-muted"><a href="{{ route('downloadBookTemplate') }}" class="text-white">{{ __('admin.download_template') }}</a></small>
                    </div>
                    <div class="alert alert-info mt-3" role="alert">
                      <strong>{{ __('admin.import_instructions') }}:</strong>
                      <ul class="mb-0 mt-2">
                        <li>{{ __('admin.instruction_1') }}</li>
                        <li>{{ __('admin.instruction_2') }}</li>
                        <li>{{ __('admin.instruction_3') }}</li>
                        <li>{{ __('admin.instruction_4') }}</li>
                        <li>{{ __('admin.instruction_5') }}</li>
                      </ul>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('general.cancel') }}</button>
                    <button type="submit" class="btn btn-warning">{{ __('admin.import_books') }}</button>
                  </div>
                </form>
              </div>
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
