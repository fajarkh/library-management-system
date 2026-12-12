<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_teacher_list(): void
    {
        $this->actingAs($this->admin());
        Guru::factory()->create(['nama_lengkap' => 'Needle Teacher']);

        $this->get('/guru_page')
            ->assertOk()
            ->assertSee('Needle Teacher');
    }

    public function test_admin_can_create_a_teacher(): void
    {
        $this->actingAs($this->admin());

        $this->post('/store_guru', [
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'nip' => '123456',
            'status_aktif' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('gurus', [
            'nama_lengkap' => 'Budi Santoso',
            'nip' => '123456',
            'status_aktif' => 1,
        ]);
    }

    public function test_creating_a_teacher_requires_a_name(): void
    {
        $this->actingAs($this->admin());

        $this->from('/add_guru')
            ->post('/store_guru', ['nama_lengkap' => ''])
            ->assertRedirect('/add_guru')
            ->assertSessionHasErrors('nama_lengkap');
    }

    public function test_admin_can_update_a_teacher(): void
    {
        $this->actingAs($this->admin());
        $guru = Guru::factory()->create(['nama_lengkap' => 'Old Name']);

        $this->post('/update_guru/'.$guru->id, [
            'nama_lengkap' => 'New Name',
            'jenis_ptk_id_str' => 'Guru Kelas',
        ])->assertRedirect('/guru_page');

        $guru->refresh();

        $this->assertSame('New Name', $guru->nama_lengkap);
        $this->assertSame('Guru Kelas', $guru->jenis_ptk);
    }

    public function test_admin_can_delete_a_teacher(): void
    {
        $this->actingAs($this->admin());
        $guru = Guru::factory()->create();

        $this->delete('/guru_delete/'.$guru->id)->assertRedirect();

        $this->assertSoftDeleted('gurus', ['id' => $guru->id]);
    }

    public function test_non_admin_cannot_manage_teachers(): void
    {
        $this->actingAs(User::factory()->create(['usertype' => 'user']));
        $guru = Guru::factory()->create();

        $this->get('/guru_page')->assertForbidden();
        $this->post('/store_guru', ['nama_lengkap' => 'X'])->assertForbidden();
        $this->delete('/guru_delete/'.$guru->id)->assertForbidden();
    }

    private function admin(): User
    {
        return User::factory()->create(['usertype' => 'admin']);
    }
}
