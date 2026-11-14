---
name: library-management
description: "Gunakan saat menganalisis, membuat, atau memperbaiki fitur katalog buku, kategori, akun/role, QR buku, peminjaman, persetujuan, pengembalian, stok, dan riwayat pada aplikasi Library Management System ini."
argument-hint: "Jelaskan fitur atau bug perpustakaan yang ingin dikerjakan"
---

# Alur Kerja Domain Perpustakaan

Ikuti alur ini agar perubahan domain buku dan peminjaman konsisten dengan struktur aplikasi.

## Prinsip Arsitektur Integrasi

- Sistem Perpustakaan dan Sistem Informasi Sekolah tetap aplikasi serta database terpisah. Integrasi dilakukan melalui API; jangan menambah koneksi langsung ke database sekolah.
- Sistem Informasi Sekolah adalah master identitas siswa/guru. Perpustakaan menyimpan local projection pada `library_members`; perubahan identitas sumber masuk lewat sinkronisasi, bukan edit bebas di aplikasi perpustakaan.
- `users` tetap untuk akun yang dapat login. Anggota perpustakaan tidak harus memiliki akun; relasi akun ke anggota bersifat opsional.
- UUID permanen yang dibuat sumber sekolah (`person_id`) adalah ID lintas aplikasi. `users.id`, ID tabel sumber lokal, dan NIS/NISN/NIP bukan pengganti UUID tersebut.
- Tabel `library_members`, relasi `borrows.member_id`, client/service sinkronisasi, dan command `school:sync-members` sudah tersedia. Tetap periksa migration, config, dan implementasi sebelum memperluas kontraknya; API Sistem Informasi Sekolah tetap eksternal dan belum bisa diverifikasi dari repositori ini.

## 1. Petakan alur yang ada

1. Periksa `routes/web.php` atau `routes/api.php` untuk menemukan endpoint dan middleware.
2. Telusuri controller yang dipanggil, model/relasi terkait, migration, serta view Blade atau komponen Livewire.
3. Periksa factory, seeder, dan tes yang memengaruhi alur tersebut.
4. Verifikasi aturan aktual pada kode. Jangan menganggap README, data seed, nama route, atau status yang tampak seragam selalu sesuai implementasi.

## 2. Tetapkan invariant domain

- Pengguna hanya dapat melihat dan mengelola transaksi peminjamannya sendiri; admin hanya melalui pemeriksaan otorisasi server.
- Status peminjaman harus mengikuti nilai dan transisi yang sudah diterapkan. Data legacy/seeder dapat memakai `Pending`, sedangkan permintaan baru memakai `Applied`; keduanya diperlakukan sebagai permintaan aktif.
- Persetujuan harus memeriksa ketersediaan stok. Perubahan status dan stok perlu satu transaksi serta perlindungan terhadap permintaan bersamaan dan aksi berulang.
- Penghapusan buku, kategori, atau pengguna dapat berdampak pada relasi peminjaman; periksa foreign key dan konsekuensi data sebelum mengubah perilaku.
- QR dan PDF hanya boleh dibangun dari data yang dipercaya, dengan keluaran serta akses yang sesuai tujuan.
- Identitas sumber dan status sekolah berbeda dari `membership_status` yang dikelola perpustakaan; jangan menggabungkan atau saling menimpa kedua status.
- Anggota nonaktif/lulus tetap menyimpan histori pinjam-kembali. Jangan hard-delete anggota atau transaksi akibat perubahan status dari sekolah.

## 3. Implementasikan dengan pola proyek

- Pertahankan Laravel 10, PHP yang kompatibel dengan `composer.json`, Eloquent, dan struktur `app/`, `routes/`, `resources/views/`, serta `database/` yang sudah ada.
- Gunakan route middleware untuk autentikasi/admin dan pemeriksaan kepemilikan/otorisasi pada server.
- Validasi seluruh input; gunakan Form Request untuk fitur baru atau validasi kompleks.
- Gunakan HTTP verb yang sesuai untuk mutasi; jangan menambah perubahan data lewat GET.
- Jika skema berubah, buat migration yang aman dan dapat di-rollback; jangan menghapus/mengubah data secara destruktif tanpa kebutuhan eksplisit.
- Untuk unggahan, ikuti praktik di `.github/instructions/security.instructions.md`; jangan menaruh nama file dari request langsung pada path penyimpanan.
- Hindari refactor yang tidak diperlukan dan jangan menambah dependency tanpa persetujuan.

## 4. Alur Implementasi Integrasi Sekolah

Lakukan bertahap hanya bila tugas memang meminta integrasi:

1. Audit semua pemakaian `users`, `usertype`, dan `borrows.user_id`; bedakan akun admin/petugas dari peminjam. Verifikasi skema aktual dan pastikan backup tersedia sebelum migration data.
2. Buat tabel dan model `library_members` terlebih dahulu. Tetapkan unique constraint untuk `member_code` dan pasangan sumber + UUID. Pertahankan `users` dan alur lama selama fondasi belum tervalidasi.
3. Tambahkan `borrows.member_id` nullable; mapping akun peminjam lama ke anggota lokal dan backfill histori. Bandingkan jumlah transaksi serta relasi sebelum migrasi kode. Jangan menghapus `user_id` lama pada tahap ini.
4. Tambahkan identitas sekolah ke anggota dan cocokkan data lama secara terverifikasi. Gunakan nomor identitas hanya sebagai petunjuk; jangan auto-match berdasarkan nama saja. Kasus ambigu harus masuk tinjauan manual.
5. Untuk sinkronisasi, pisahkan HTTP client, mapper, service, dan Artisan command sesuai pola proyek. Validasi response, gunakan upsert idempotent berbasis `(source_system, school_person_id)`, dan jangan menimpa field milik perpustakaan.
6. Terapkan full sync dahulu dan proses pagination secara lengkap. Setelah sukses tervalidasi, aktifkan incremental sync dengan cursor/timestamp yang hanya dimajukan setelah seluruh batch berhasil.
7. Catat state dan hasil sinkronisasi tanpa token atau data pribadi berlebihan. Tambahkan timeout, retry/backoff terbatas, dan pencegahan proses tumpang tindih. Saat API tidak tersedia, pertahankan data lokal dan histori.
8. Pertahankan login perpustakaan yang ada. Jangan implementasikan SSO atau sinkronisasi password kecuali diminta secara eksplisit.

## 5. Buktikan perilaku

Tambahkan atau sesuaikan tes PHPUnit setidaknya untuk:

- jalur sukses berdasarkan role dan kepemilikan;
- pengguna anonim/non-admin atau pemilik lain ditolak;
- input, ID, stok, dan transisi status yang tidak valid;
- persetujuan/pengembalian tidak menggandakan perubahan stok;
- kasus batas seperti data tidak ditemukan dan stok kosong.
- (Jika integrasi dikerjakan) UUID yang sama menghasilkan upsert, record berbeda tidak tertukar, status nonaktif tidak menghapus histori, API gagal tidak merusak data lokal, dan transaksi lama tetap terhubung setelah backfill.

Jalankan tes terarah yang relevan, lalu `vendor/bin/pint --dirty` untuk perubahan PHP. Gunakan script build frontend melalui pnpm bila tersedia. Laporkan tes yang dijalankan dan hasilnya.
