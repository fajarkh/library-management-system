<?php

namespace App\Services\Dapodik;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DapodikGuruImportService
{
    /**
     * Import Dapodik GTK records into local teacher rows and login accounts.
     *
     * The import is idempotent: existing rows are matched by `ptk_id` so re-running
     * only refreshes teacher data and reuses the linked login account.
     *
     * @param  iterable<int, array<string, mixed>>  $items
     * @return int Number of teacher records processed.
     */
    public function import(iterable $items): int
    {
        $password = (string) config('services.dapodik.default_password', '123123');
        $imported = 0;

        foreach ($items as $item) {
            $ptkId = $item['ptk_id'] ?? null;

            if (empty($ptkId)) {
                continue;
            }

            $guru = Guru::withTrashed()->firstOrNew(['ptk_id' => $ptkId]);

            if ($guru->trashed()) {
                $guru->restore();
            }

            $user = $guru->user_id !== null ? User::find($guru->user_id) : null;

            if ($user === null) {
                $user = User::create([
                    'name' => $item['nama'] ?? 'Guru',
                    'email' => $this->uniqueEmail($item),
                    'phone' => $item['no_hp'] ?? null,
                    'address' => $item['alamat'] ?? null,
                    'password' => Hash::make($password),
                ]);
            }

            $guru->fill($this->mapFields($item));
            $guru->user_id = $user->id;
            $guru->save();

            $imported++;
        }

        return $imported;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function mapFields(array $item): array
    {
        return [
            'tahun_ajaran_id' => $item['tahun_ajaran_id'] ?? null,
            'ptk_terdaftar_id' => $item['ptk_terdaftar_id'] ?? null,
            'ptk_induk' => $item['ptk_induk'] ?? null,
            'tanggal_surat_tugas' => $item['tanggal_surat_tugas'] ?? null,
            'nama_lengkap' => $item['nama'] ?? 'Guru',
            'jenis_kelamin' => $item['jenis_kelamin'] ?? null,
            'tempat_lahir' => $item['tempat_lahir'] ?? null,
            'tanggal_lahir' => $item['tanggal_lahir'] ?? null,
            'agama_id' => isset($item['agama_id']) ? (string) $item['agama_id'] : null,
            'agama_id_str' => $item['agama_id_str'] ?? null,
            'nuptk' => $item['nuptk'] ?? null,
            'nik' => $item['nik'] ?? null,
            'jenis_ptk_id' => $item['jenis_ptk_id'] ?? null,
            'jenis_ptk_id_str' => $item['jenis_ptk_id_str'] ?? null,
            'jabatan_ptk_id' => $item['jabatan_ptk_id'] ?? null,
            'jabatan_ptk_id_str' => $item['jabatan_ptk_id_str'] ?? null,
            'status_kepegawaian_id' => isset($item['status_kepegawaian_id']) ? (string) $item['status_kepegawaian_id'] : null,
            'status_kepegawaian_id_str' => $item['status_kepegawaian_id_str'] ?? null,
            'nip' => $item['nip'] ?? null,
            'status_kepegawaian' => $item['status_kepegawaian_id_str'] ?? $item['status_kepegawaian'] ?? null,
            'jenis_ptk' => $item['jenis_ptk_id_str'] ?? $item['jenis_ptk'] ?? null,
            'agama' => $item['agama_id_str'] ?? $item['agama'] ?? null,
            'alamat' => $item['alamat'] ?? null,
            'no_hp' => $item['no_hp'] ?? null,
            'email' => $item['email'] ?? null,
            'pendidikan_terakhir' => $item['pendidikan_terakhir'] ?? null,
            'jurusan' => $item['jurusan'] ?? null,
            'bidang_studi_terakhir' => $item['bidang_studi_terakhir'] ?? null,
            'pangkat_golongan_terakhir' => $item['pangkat_golongan_terakhir'] ?? null,
            'status_aktif' => $item['status_aktif'] ?? true,
            'tanggal_masuk' => $item['tanggal_masuk'] ?? null,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function uniqueEmail(array $item): string
    {
        $email = $item['email'] ?? null;

        if (empty($email)) {
            $email = 'guru-'.Str::slug($item['nama'] ?? 'guru').'@sekolah.com';
        }

        $base = $email;
        $suffix = 1;

        while (User::where('email', $email)->exists()) {
            $email = $this->withSuffix($base, $suffix++);
        }

        return $email;
    }

    private function withSuffix(string $email, int $suffix): string
    {
        $at = strrpos($email, '@');

        if ($at === false) {
            return $email.'-'.$suffix;
        }

        return substr($email, 0, $at).'-'.$suffix.substr($email, $at);
    }
}
