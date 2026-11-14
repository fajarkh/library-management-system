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

          {{-- ✅ Flash Message --}}
          @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session()->get('message') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('Close') }}">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          {{-- 🧍 All Users Table --}}
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0">{{ __('All Users') }}</h4>
            </div>

            @include('components.table-filters', [
              'filterFields' => [
                'name' => __('Name'),
                'email' => __('Email'),
                'phone' => __('Phone'),
                'address' => __('Address'),
                'type' => __('User Type'),
              ],
              'searchPlaceholder' => __('Search users...'),
            ])

            <div class="card-body">
              <div class="table-responsive table-vertical-scroll">
                <table class="table table-bordered table-hover align-middle">
                <thead>
                  <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('Address') }}</th>
                    <th>{{ __('User Type') }}</th>
                    <th>{{ __('Actions') }}</th>
                  </tr>
                </thead>

                <tbody>
                  @forelse($data as $user)
                    <tr>
                      <td>{{ $user->name }}</td>
                      <td>{{ $user->email }}</td>
                      <td>{{ $user->phone ?? '-' }}</td>
                      <td>{{ $user->address ?? '-' }}</td>
                      <td>{{ ucfirst($user->usertype) }}</td>
                      <td>
                        @if($user->usertype != 'admin')
                          <a href="{{ url('edit_user', $user->id) }}" class="btn btn-info btn-sm">{{ __('Edit') }}</a>
                          <a href="{{ url('delete_user', $user->id) }}" onclick="confirmation(event)" class="btn btn-danger btn-sm">{{ __('Delete') }}</a>
                        @else
                          <span class="text-muted">{{ __('Admin') }}</span>
                        @endif
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center text-muted">{{ __('No users found.') }}</td>
                    </tr>
                  @endforelse
                </tbody>
                </table>
              </div>
              <div class="pt-3">
                {{ $data->links('pagination::bootstrap-4') }}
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
        var urlToRedirect = ev.currentTarget.getAttribute('href');

        swal({
          title: "Are you sure?",
          text: @json(__('Once deleted, this user cannot be restored!')),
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
