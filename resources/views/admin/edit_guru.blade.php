<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  @include('admin.css')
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

    label {
      color: #fff;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .form-control {
      background-color: #3a3f4b;
      border: 1px solid #555;
      color: #fff;
    }

    .form-control:focus {
      background-color: #3a3f4b;
      border-color: #007bff;
      color: #fff;
      box-shadow: none;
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

        {{-- Validation Errors --}}
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            @foreach($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('general.close') }}">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif

        {{-- Edit Guru Form --}}
        <div class="card mx-auto" style="max-width: 800px;">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">{{ __('admin.edit_guru') }}</h4>
            <a href="{{ url('guru_page') }}" class="btn btn-sm btn-secondary">← {{ __('general.back') }}</a>
          </div>

          <div class="card-body">
            <form action="{{ url('update_guru', $data->id) }}" method="POST">
              @csrf

              @include('admin.guru-form-fields', ['guru' => $data])

              <div class="mt-4 text-center">
                <button type="submit" class="btn btn-info">{{ __('admin.update_guru') }}</button>
                <a href="{{ url('guru_page') }}" class="btn btn-outline-light">{{ __('general.cancel') }}</a>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>

    @include('admin.footer')
  </div>
</body>
</html>
