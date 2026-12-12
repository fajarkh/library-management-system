<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\User;
use App\Services\Dapodik\DapodikGuruImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DapodikGuruImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_creates_teacher_rows_and_login_accounts(): void
    {
        $imported = app(DapodikGuruImportService::class)->import([
            $this->item(['ptk_id' => 'ptk-001', 'nama' => 'Budi Santoso']),
        ]);

        $this->assertSame(1, $imported);

        $user = User::firstWhere('email', 'guru-budi-santoso@sekolah.com');

        $this->assertNotNull($user);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertDatabaseHas('gurus', [
            'ptk_id' => 'ptk-001',
            'nama_lengkap' => 'Budi Santoso',
            'user_id' => $user->id,
        ]);
    }

    public function test_import_reuses_the_linked_account_and_is_idempotent(): void
    {
        $service = app(DapodikGuruImportService::class);

        $service->import([$this->item(['ptk_id' => 'ptk-001', 'nama' => 'Nama Lama'])]);
        $service->import([$this->item(['ptk_id' => 'ptk-001', 'nama' => 'Nama Baru'])]);
        $service->import([$this->item(['ptk_id' => 'ptk-001', 'nama' => 'Nama Baru'])]);

        $guru = Guru::firstWhere('ptk_id', 'ptk-001');

        $this->assertSame(1, Guru::count());
        $this->assertSame(1, User::count());
        $this->assertSame('Nama Baru', $guru->nama_lengkap);
        $this->assertSame(User::first()->id, $guru->user_id);
    }

    public function test_import_keeps_login_emails_unique_per_teacher(): void
    {
        $imported = app(DapodikGuruImportService::class)->import([
            $this->item(['ptk_id' => 'ptk-001', 'nama' => 'Nama Sama']),
            $this->item(['ptk_id' => 'ptk-002', 'nama' => 'Nama Sama']),
        ]);

        $this->assertSame(2, $imported);
        $this->assertSame(2, User::count());
        $this->assertSame(2, User::query()->distinct()->count('email'));
    }

    public function test_import_uses_provided_dapodik_email(): void
    {
        app(DapodikGuruImportService::class)->import([
            $this->item(['ptk_id' => 'ptk-001', 'nama' => 'Budi Santoso', 'email' => 'budi@dapodik.test']),
        ]);

        $this->assertDatabaseHas('users', ['email' => 'budi@dapodik.test']);
    }

    public function test_import_skips_records_without_a_teacher_id(): void
    {
        $imported = app(DapodikGuruImportService::class)->import([
            ['nama' => 'Tanpa ID'],
            ['ptk_id' => null, 'nama' => 'Kosong'],
        ]);

        $this->assertSame(0, $imported);
        $this->assertSame(0, Guru::count());
        $this->assertSame(0, User::count());
    }

    public function test_import_restores_a_soft_deleted_teacher(): void
    {
        $guru = Guru::create(['ptk_id' => 'ptk-001', 'nama_lengkap' => 'Budi Santoso']);
        $guru->delete();

        app(DapodikGuruImportService::class)->import([
            $this->item(['ptk_id' => 'ptk-001', 'nama' => 'Budi Santoso']),
        ]);

        $this->assertSame(1, Guru::count());
        $this->assertFalse(Guru::firstWhere('ptk_id', 'ptk-001')->trashed());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function item(array $overrides = []): array
    {
        return array_merge([
            'ptk_id' => 'ptk-001',
            'nama' => 'Guru Test',
            'jenis_kelamin' => 'L',
            'email' => null,
        ], $overrides);
    }
}
