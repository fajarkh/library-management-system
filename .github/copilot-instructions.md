# Panduan Copilot — Library Management System

## Konteks Proyek

- Aplikasi Laravel 10 dengan PHP `^8.1`, Jetstream 4, Livewire 3, Sanctum 3, PHPUnit 10, Pint, dan Tailwind CSS 3. Periksa `composer.json` dan `package.json` sebelum mengandalkan versi tertentu.
- Domain utama: `Book`, `Category`, `Borrow`, dan `User`; alur HTTP web berada di `routes/web.php` dan controller di `app/Http/Controllers/`.
- Akses admin memakai middleware `admin` dan nilai `users.usertype === 'admin'`. Pertahankan model otorisasi yang ada kecuali tugas secara eksplisit memperbaikinya.
- Rencana integrasi menetapkan aplikasi dan database sekolah tetap terpisah. Sistem Informasi Sekolah adalah sumber identitas siswa/guru; perpustakaan hanya menyimpan salinan lokal melalui API, bukan mengakses database sekolah secara langsung.
- Fondasi pemisahan akun login (`users`) dan anggota (`library_members`), serta relasi `borrows.member_id`, sudah diimplementasikan dengan kolom `borrows.user_id` tetap untuk kompatibilitas histori. Periksa migration dan kode aktual sebelum mengandalkannya.
- Ikuti struktur dan gaya di file sejenis. Jangan menambah dependensi atau mengubah framework tanpa persetujuan.

## Aturan Perubahan

- Sebelum mengubah kode, telusuri rute, controller, model, migration, Blade/Livewire, dan test yang terlibat; pertahankan alur yang tidak terkait.
- Validasi input di server. Gunakan Form Request untuk validasi fitur baru atau aturan yang cukup kompleks; ikuti pola setempat untuk perubahan kecil yang sudah ada.
- Gunakan Eloquent dan relasi bertipe; hindari query N+1, SQL mentah, dan perubahan skema destruktif.
- Untuk perubahan peminjaman, pastikan kepemilikan peminjaman, transisi status, dan ketersediaan stok konsisten. Perubahan stok dan status harus atomik dan aman terhadap permintaan bersamaan.
- Perubahan skema anggota/peminjaman harus bertahap dan menjaga histori: tambahkan dan backfill relasi baru, validasi pemetaan/jumlah transaksi, pertahankan `borrows.user_id` sampai migrasi dan kode tervalidasi. Jangan mencocokkan anggota lama berdasarkan nama saja.
- Jika mengimplementasikan sinkronisasi sekolah, buat proses idempotent berbasis UUID permanen dan sumber data, jangan menimpa field yang dikelola perpustakaan, dan pertahankan data lokal saat API gagal.
- Perubahan data harus memakai HTTP verb yang sesuai dan route bernama bila memungkinkan. Jangan menambah aksi yang mengubah data melalui GET.
- Blade harus meng-escape keluaran secara default. Jangan menampilkan input pengguna sebagai HTML tepercaya.
- Tambahkan atau perbarui tes PHPUnit untuk jalur sukses, penolakan akses/validasi, serta kasus batas yang relevan.
- Setelah perubahan PHP, jalankan tes terarah dan `vendor/bin/pint --dirty` bila tersedia. Untuk perubahan aset frontend, gunakan script build melalui pnpm bila tersedia.
- Gunakan `pnpm` untuk dependency dan script frontend sesuai rencana integrasi serta `pnpm-lock.yaml`; Composer/Artisan tetap digunakan untuk PHP/Laravel. Verifikasi perintah dan scripts yang tersedia sebelum menjalankannya.

## Referensi Khusus

- Aturan keamanan untuk rute, controller, model, migration, dan Blade: [security.instructions.md](./instructions/security.instructions.md).
- Alur terarah untuk fitur/perbaikan domain katalog dan peminjaman: [skill library-management](./skills/library-management/SKILL.md).
- README berisi gambaran instalasi dan fitur, tetapi periksa implementasi aktual karena dokumentasi atau data seed bisa berbeda dari kode.
