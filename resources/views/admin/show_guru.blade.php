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

          {{-- Flash Message --}}
          @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session()->get('message') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('general.close') }}">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          @endif

          {{-- Guru Table --}}
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
              <h4 class="mb-0">{{ __('admin.all_guru') }}</h4>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-success btn-sm" id="open-dapodik-modal">
                  <i class="fa fa-download me-1"></i>{{ __('admin.dapodik_button') }}
                </button>
                <a href="{{ url('add_guru') }}" class="btn btn-primary btn-sm">+ {{ __('admin.add_new_guru') }}</a>
              </div>
            </div>

            @include('components.table-filters', [
              'filterFields' => [
                'name' => __('admin.guru_name'),
                'nip' => __('admin.nip'),
                'nuptk' => __('admin.nuptk'),
                'nik' => __('admin.nik'),
                'jenis_ptk' => __('admin.teacher_type'),
                'jabatan' => __('admin.position'),
                'status_kepegawaian' => __('admin.employment_status'),
                'phone' => __('admin.phone'),
                'email' => __('admin.email'),
              ],
              'searchPlaceholder' => __('admin.search_guru'),
            ])

            <div class="card-body">
              <div class="table-responsive table-vertical-scroll">
                <table class="table table-bordered table-hover align-middle">
                <thead>
                  <tr>
                    <th>{{ __('admin.guru_name') }}</th>
                    <th>{{ __('admin.gender') }}</th>
                    <th>{{ __('admin.nip') }}</th>
                    <th>{{ __('admin.nuptk') }}</th>
                    <th>{{ __('admin.teacher_type') }}</th>
                    <th>{{ __('admin.position') }}</th>
                    <th>{{ __('admin.phone') }}</th>
                    <th>{{ __('admin.active_status') }}</th>
                    <th>{{ __('admin.action') }}</th>
                  </tr>
                </thead>

                <tbody>
                  @forelse($data as $guru)
                    <tr>
                      <td>{{ $guru->nama_lengkap }}</td>
                      <td>{{ $guru->jenis_kelamin === 'L' ? __('admin.male') : ($guru->jenis_kelamin === 'P' ? __('admin.female') : '-') }}</td>
                      <td>{{ $guru->nip ?? '-' }}</td>
                      <td>{{ $guru->nuptk ?? '-' }}</td>
                      <td>{{ $guru->jenis_ptk_id_str ?? '-' }}</td>
                      <td>{{ $guru->jabatan_ptk_id_str ?? '-' }}</td>
                      <td>{{ $guru->no_hp ?? '-' }}</td>
                      <td>
                        @if($guru->status_aktif)
                          <span class="badge badge-success">{{ __('admin.active') }}</span>
                        @else
                          <span class="badge badge-secondary">{{ __('admin.inactive') }}</span>
                        @endif
                      </td>
                      <td>
                        <a href="{{ url('edit_guru', $guru->id) }}" class="btn btn-info btn-sm">{{ __('admin.edit') }}</a>
                        <form action="{{ route('guru_delete', $guru->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirmGuruDelete(event, this)">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm">{{ __('admin.delete') }}</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="9" class="text-center text-muted">{{ __('admin.no_guru_found') }}</td>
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

    {{-- Dapodik Guru Import Modal --}}
    @livewire('modal-ambil-dapodik-guru')

    <script>
      // Open Dapodik Guru Import Modal
      document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('open-dapodik-modal');
        if (btn) {
          btn.addEventListener('click', function() {
            window.dispatchEvent(new CustomEvent('open-dapodik-guru-modal'));
          });
        }
      });

      function confirmGuruDelete(ev, form) {
        ev.preventDefault();

        swal({
          title: @json(__('admin.are_you_sure')),
          text: @json(__('admin.once_deleted_guru_cannot_restore')),
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            form.submit();
          }
        });

        return false;
      }
    </script>
    @stack('scripts')
  </body>
</html>
