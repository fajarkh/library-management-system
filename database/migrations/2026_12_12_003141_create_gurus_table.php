<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tahun_ajaran_id')->nullable();
            $table->string('ptk_terdaftar_id')->nullable();
            $table->string('ptk_id')->unique()->nullable();
            $table->string('ptk_induk')->nullable();
            $table->date('tanggal_surat_tugas')->nullable();
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin', 2)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama_id')->nullable();
            $table->string('agama_id_str')->nullable();
            $table->string('nuptk')->nullable();
            $table->string('nik')->nullable();
            $table->string('jenis_ptk_id')->nullable();
            $table->string('jenis_ptk_id_str')->nullable();
            $table->string('jabatan_ptk_id')->nullable();
            $table->string('jabatan_ptk_id_str')->nullable();
            $table->string('status_kepegawaian_id')->nullable();
            $table->string('status_kepegawaian_id_str')->nullable();
            $table->string('nip')->nullable();
            $table->string('status_kepegawaian')->nullable();
            $table->string('jenis_ptk')->nullable();
            $table->string('agama')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('email')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('bidang_studi_terakhir')->nullable();
            $table->string('pangkat_golongan_terakhir')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->date('tanggal_masuk')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};
