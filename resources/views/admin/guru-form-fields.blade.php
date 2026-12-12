@php($guru = $guru ?? null)

<div class="mb-3">
  <label for="nama_lengkap">{{ __('admin.guru_name') }}</label>
  <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $guru->nama_lengkap ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
  <label for="jenis_kelamin">{{ __('admin.gender') }}</label>
  <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
    <option value="">-</option>
    <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? null) === 'L')>{{ __('admin.male') }}</option>
    <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? null) === 'P')>{{ __('admin.female') }}</option>
  </select>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label for="tempat_lahir">{{ __('admin.birth_place') }}</label>
      <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $guru->tempat_lahir ?? '') }}" class="form-control">
    </div>
  </div>
  <div class="col-md-6">
    <div class="mb-3">
      <label for="tanggal_lahir">{{ __('admin.birth_date') }}</label>
      <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru?->tanggal_lahir?->format('Y-m-d')) }}" class="form-control">
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="mb-3">
      <label for="nik">{{ __('admin.nik') }}</label>
      <input type="text" id="nik" name="nik" value="{{ old('nik', $guru->nik ?? '') }}" class="form-control">
    </div>
  </div>
  <div class="col-md-4">
    <div class="mb-3">
      <label for="nuptk">{{ __('admin.nuptk') }}</label>
      <input type="text" id="nuptk" name="nuptk" value="{{ old('nuptk', $guru->nuptk ?? '') }}" class="form-control">
    </div>
  </div>
  <div class="col-md-4">
    <div class="mb-3">
      <label for="nip">{{ __('admin.nip') }}</label>
      <input type="text" id="nip" name="nip" value="{{ old('nip', $guru->nip ?? '') }}" class="form-control">
    </div>
  </div>
</div>

<div class="mb-3">
  <label for="agama_id_str">{{ __('admin.religion') }}</label>
  <input type="text" id="agama_id_str" name="agama_id_str" value="{{ old('agama_id_str', $guru->agama_id_str ?? '') }}" class="form-control">
</div>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label for="no_hp">{{ __('admin.phone') }}</label>
      <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $guru->no_hp ?? '') }}" class="form-control">
    </div>
  </div>
  <div class="col-md-6">
    <div class="mb-3">
      <label for="email">{{ __('admin.email') }}</label>
      <input type="email" id="email" name="email" value="{{ old('email', $guru->email ?? '') }}" class="form-control">
    </div>
  </div>
</div>

<div class="mb-3">
  <label for="alamat">{{ __('admin.address') }}</label>
  <textarea id="alamat" name="alamat" class="form-control" rows="3">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label for="jenis_ptk_id_str">{{ __('admin.teacher_type') }}</label>
      <input type="text" id="jenis_ptk_id_str" name="jenis_ptk_id_str" value="{{ old('jenis_ptk_id_str', $guru->jenis_ptk_id_str ?? '') }}" class="form-control">
    </div>
  </div>
  <div class="col-md-6">
    <div class="mb-3">
      <label for="jabatan_ptk_id_str">{{ __('admin.position') }}</label>
      <input type="text" id="jabatan_ptk_id_str" name="jabatan_ptk_id_str" value="{{ old('jabatan_ptk_id_str', $guru->jabatan_ptk_id_str ?? '') }}" class="form-control">
    </div>
  </div>
</div>

<div class="mb-3">
  <label for="status_kepegawaian_id_str">{{ __('admin.employment_status') }}</label>
  <input type="text" id="status_kepegawaian_id_str" name="status_kepegawaian_id_str" value="{{ old('status_kepegawaian_id_str', $guru->status_kepegawaian_id_str ?? '') }}" class="form-control">
</div>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label for="tanggal_masuk">{{ __('admin.join_date') }}</label>
      <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $guru?->tanggal_masuk?->format('Y-m-d')) }}" class="form-control">
    </div>
  </div>
  <div class="col-md-6">
    <div class="mb-3">
      <label for="pendidikan_terakhir">{{ __('admin.last_education') }}</label>
      <input type="text" id="pendidikan_terakhir" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $guru->pendidikan_terakhir ?? '') }}" class="form-control">
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label for="jurusan">{{ __('admin.major') }}</label>
      <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $guru->jurusan ?? '') }}" class="form-control">
    </div>
  </div>
  <div class="col-md-6">
    <div class="mb-3">
      <label for="bidang_studi_terakhir">{{ __('admin.study_field') }}</label>
      <input type="text" id="bidang_studi_terakhir" name="bidang_studi_terakhir" value="{{ old('bidang_studi_terakhir', $guru->bidang_studi_terakhir ?? '') }}" class="form-control">
    </div>
  </div>
</div>

<div class="mb-3">
  <label for="pangkat_golongan_terakhir">{{ __('admin.rank_grade') }}</label>
  <input type="text" id="pangkat_golongan_terakhir" name="pangkat_golongan_terakhir" value="{{ old('pangkat_golongan_terakhir', $guru->pangkat_golongan_terakhir ?? '') }}" class="form-control">
</div>

<div class="mb-3 form-check">
  <input type="checkbox" id="status_aktif" name="status_aktif" value="1" class="form-check-input" @checked(old('status_aktif', $guru->status_aktif ?? true))>
  <label class="form-check-label" for="status_aktif">{{ __('admin.active_status') }}</label>
</div>
