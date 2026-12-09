<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head> 
    @include('admin.css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
      integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
      crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
      .page-header {
        margin-bottom: 0;
      }

      .card {
        background: #2f333e;
        border: none;
        border-radius: 8px;
        color: #fff;
      }

      .card-header {
        border-bottom: 1px solid rgba(255,255,255,0.1);
      }

      .table th {
        background-color: #007bff;
        color: white;
        text-align: center;
      }

      .table td {
        vertical-align: middle;
        text-align: center;
      }

      .form-inline input {
        border-radius: 6px;
        margin-right: 10px;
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

          {{-- Add Category --}}
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0">{{ __('admin.add_new_category') }}</h4>
            </div>
            <div class="card-body">
              <form class="form-inline" action="{{ url('add_category') }}" method="POST">
                @csrf
                <div class="form-group mb-2">
                  <label for="category" class="sr-only">{{ __('admin.category_name') }}</label>
                  <input type="text" name="category" id="category" class="form-control" placeholder="{{ __('admin.enter_category_name') }}" required>
                </div>
                <button type="submit" class="btn btn-primary mb-2">{{ __('admin.add') }}</button>
              </form>
            </div>
          </div>

          {{-- Category List --}}
          <div class="card">
            <div class="card-header">
              <h4 class="mb-0">{{ __('admin.category_list') }}</h4>
            </div>
            @include('components.table-filters', [
              'filterFields' => ['category' => __('admin.category_name')],
              'searchPlaceholder' => __('admin.search_categories'),
            ])
            <div class="card-body p-0">
              <div class="table-responsive table-vertical-scroll">
                <table class="table table-dark table-hover mb-0">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>{{ __('admin.category_name') }}</th>
                      <th>{{ __('admin.action') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($data as $item)
                      <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->cat_title }}</td>
                        <td>
                          <a class="btn btn-sm btn-info" href="{{ url('edit_category', $item->id) }}">
                            <i class="fa fa-pencil"></i> {{ __('admin.edit') }}
                          </a>
                          <a onclick="confirmation(event)" class="btn btn-sm btn-danger" href="{{ url('cat_delete', $item->id) }}">
                            <i class="fa fa-trash"></i> {{ __('admin.delete') }}
                          </a>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="3" class="text-center">{{ __('admin.no_categories_found') }}</td>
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
      </div>
      @include('admin.footer')
    </div>

    <div
      id="category-confirmation-messages"
      data-confirm-title="{{ __('admin.are_you_sure') }}"
      data-confirm-text="{{ __('admin.this_category_will_be_permanently_deleted') }}"
      hidden
    ></div>

    <script>
      function confirmation(ev) {
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('href');
        var messages = document.getElementById('category-confirmation-messages').dataset;

        swal(messages.confirmTitle, messages.confirmText, "warning").then(function (willDelete) {
          if (willDelete) {
            window.location.href = urlToRedirect;
          }
        });
      }
    </script>
  </body>
</html>
