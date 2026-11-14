---
name: Security Guidelines
description: "Gunakan saat mengubah autentikasi, otorisasi, rute, controller, validasi, unggahan file, query, migration, atau tampilan Blade; mencakup keamanan Laravel dan risiko yang terlihat pada alur perpustakaan."
applyTo:
  - "app/**/*.php"
  - "routes/**/*.php"
  - "database/migrations/**/*.php"
  - "resources/views/**/*.blade.php"
---

# Instruksi Keamanan

## Wajib pada Perubahan Baru

- Terapkan autentikasi dan otorisasi di server untuk setiap operasi. Jangan mengandalkan tombol yang disembunyikan atau pemeriksaan UI; pastikan pengguna hanya membaca atau mengubah data yang memang menjadi haknya.
- Batasi operasi admin dengan middleware/policy/gate. Validasi ID dan semua input dari request, termasuk pencarian, status, angka, relasi, dan unggahan.
- Gunakan Form Request untuk validasi baru atau kompleks. Validasi nilai role/status menggunakan daftar nilai yang diizinkan; jangan menerima `usertype` atau status arbitrer dari pengguna.
- Operasi yang membuat, mengubah, menghapus, menyetujui, menolak, atau mengembalikan data harus memakai POST/PATCH/PUT/DELETE dengan perlindungan CSRF. GET hanya untuk membaca atau mengunduh.
- Untuk perubahan stok dan status peminjaman, lakukan pemeriksaan dan penyimpanan dalam transaksi dengan penguncian/strategi atomik yang sesuai. Cegah stok negatif, pemrosesan ganda, dan transisi status yang tidak sah.
- Gunakan route model binding atau `findOrFail()` agar objek yang tidak ditemukan ditangani konsisten. Jangan menghapus data sebelum memeriksa kepemilikan dan izin.
- Pakai query Eloquent terparameterisasi; jangan menyusun SQL dari input. Escape keluaran Blade (`{{ }}`); hindari `{!! !!}` kecuali konten sudah disanitasi dengan jelas.
- Untuk unggahan, validasi tipe/MIME dan ukuran, gunakan nama yang dibuat server, simpan melalui Laravel Storage, dan jangan membentuk path dari nama file atau input pengguna.
- Rahasiakan kredensial, token, dan data personal di log, respons, serta source control. Gunakan konfigurasi Laravel untuk environment variables. Jangan menggunakan kredensial seed/demo di deployment.
- Untuk integrasi sekolah, gunakan API terautentikasi (bukan koneksi langsung ke database sekolah), HTTPS di luar jaringan tepercaya, token khusus dengan akses baca minimum, timeout, validasi skema response, dan pagination berbatas.
- Kirim dan simpan hanya atribut anggota yang benar-benar diperlukan. Jangan sinkronkan password, token login, alamat rumah, atau data sensitif yang tidak dibutuhkan.
- Perlakukan payload eksternal sebagai input tidak tepercaya. Validasi UUID, tipe anggota, status, tanggal, kelas, batas ukuran, dan cursor sebelum menyimpan; jangan masukkan nilai response ke query atau log tanpa kendali.
- Upsert anggota dengan UUID sumber yang stabil serta identitas sumber (`source_system` + `school_person_id`), didukung unique constraint. Jangan cocokkan record lama hanya berdasarkan nama atau memakai NIS/NISN/NIP sebagai ID lintas aplikasi.
- Sinkronisasi harus idempotent, aman untuk retry, dan tidak menghapus data lokal saat API gagal. Jangan menghapus anggota/histori ketika sumber menandai nonaktif; pisahkan status sumber dari status keanggotaan lokal.
- Jangan menimpa field yang dikelola perpustakaan (misalnya `member_code`, `membership_status`) saat memetakan data sekolah. Jangan mencatat token atau payload personal lengkap di log; batasi pesan error dan akses log.
- Lindungi command/job sinkronisasi dari tumpang tindih; perbarui cursor/waktu sukses hanya setelah seluruh halaman berhasil diproses sesuai strategi retry yang terdokumentasi.
- Tambahkan tes yang membuktikan akses tanpa izin ditolak, input invalid ditolak, kepemilikan ditegakkan, dan efek samping hanya terjadi sekali.

## Risiko yang Terlihat pada Implementasi Saat Ini

Catatan ini berasal dari pembacaan kode, bukan audit keamanan menyeluruh. Jangan menyalin pola berikut ke fitur baru:

- `routes/web.php` masih memiliki beberapa aksi admin penghapusan melalui GET (kategori, buku, dan akun); jangan memperluas pola ini. Aksi peminjaman baru sudah memakai POST/DELETE dan autentikasi.
- Operasi peminjaman kini menautkan akun ke `library_members` dan memeriksa kepemilikan pembatalan di server. Pertahankan pemeriksaan ini saat mengubah controller atau rute.
- Persetujuan, penolakan, dan pengembalian peminjaman kini memvalidasi transisi status; perubahan stok saat persetujuan/pengembalian dilakukan dalam transaksi dengan row lock.
- Unggahan gambar di `AdminController` saat ini dipindahkan ke direktori publik menggunakan nama file asli. Jangan memperluas pola tersebut; gunakan penyimpanan yang aman bila alur ini disentuh.
- Data legacy/seeder memakai `Pending`, sedangkan alur permintaan baru membuat `Applied`. Kedua status diperlakukan sebagai permintaan aktif; pertahankan pemetaan dan transisi ini atau lakukan migrasi status yang eksplisit.
- `borrows.member_id` dan `library_members` sekarang tersedia. `borrows.user_id` tetap untuk kompatibilitas dan dapat null saat akun dihapus; jangan menghapus kolom legacy sebelum pemakaian dan histori tervalidasi.

Jika perubahan yang sedang dikerjakan menyentuh risiko di atas, tangani hanya bagian yang relevan dengan permintaan, pertahankan kompatibilitas perilaku yang dimaksud, dan tambahkan tes. Jika tidak terkait, jangan melakukan refactor keamanan luas; beri tahu pemilik tugas bila risiko tersebut berdampak langsung.
