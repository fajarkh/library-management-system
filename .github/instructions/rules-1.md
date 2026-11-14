# Copilot Custom Instructions - Auto-Save Pasted Text

## Aturan Penanganan Pasted Text
Setiap kali pengguna melampirkan teks panjang yang terdeteksi sebagai `Pasted text` di dalam sesi chat, ikuti langkah-langkah berikut secara otomatis sebelum atau bersamaan dengan menjawab pertanyaan utama:

1. **Simpan ke Workspace**: Buat file baru untuk menyimpan isi lengkap dari `Pasted text` tersebut ke dalam direktori `.copilot-pasted/` di root workspace proyek yang sedang aktif.
2. **Format Penamaan File**: Gunakan format nama file `YYYY-MM-DD_HH-mm-ss_[topik-singkat].[ekstensi]` (contoh: `2026-11-15_00-33-00_error-log.txt` atau `.json` / `.md` menyesuaikan isi teks).
3. **Pastikan Tidak Mengotori Git**: Periksa file `.gitignore` di root proyek. Jika belum ada, tambahkan baris `.copilot-pasted/` ke dalam `.gitignore` agar file sementara ini tidak ikut ter-commit secara tidak sengaja.
4. **Konfirmasi Singkat**: Beri tahu pengguna nama dan lokasi file yang baru saja disimpan dalam satu baris singkat di awal atau akhir jawaban.
