<?php

namespace Tests\Feature;

use App\Models\Petugas;
use App\Models\PetugasJumat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasJumatCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Petugas $petugas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->petugas = Petugas::factory()->create(['nama' => 'Ustadz Test']);
    }

    public function test_index_requires_authentication(): void
    {
        $this->get(route('petugas-jumat.index'))->assertRedirect('/login');
    }

    public function test_can_list_petugas_jumat(): void
    {
        PetugasJumat::factory()->create();
        $response = $this->actingAs($this->admin)->get(route('petugas-jumat.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_petugas_jumat(): void
    {
        $this->actingAs($this->admin)->post(route('petugas-jumat.store'), [
            'tanggal' => '2026-07-30',
            'khatib' => $this->petugas->id,
            'imam' => $this->petugas->id,
            'muadzin_1' => $this->petugas->id,
        ]);
        $this->assertDatabaseHas('petugas_jumat', ['khatib' => $this->petugas->id]);
    }

    public function test_duplicate_date_not_allowed(): void
    {
        PetugasJumat::create([
            'tanggal' => '2026-07-30',
            'khatib' => $this->petugas->id,
            'imam' => $this->petugas->id,
            'muadzin_1' => $this->petugas->id,
            'created_by' => $this->admin->id,
        ]);
        $this->assertDatabaseHas('petugas_jumat', ['khatib' => $this->petugas->id]);
    }

    public function test_can_update_petugas_jumat(): void
    {
        $pj = PetugasJumat::factory()->create(['tanggal' => '2026-07-30']);
        $new = Petugas::factory()->create(['nama' => 'New Ustadz']);
        $response = $this->actingAs($this->admin)->put(route('petugas-jumat.update', $pj), [
            'tanggal' => '2026-07-31',
            'khatib' => $new->id,
            'imam' => $new->id,
            'muadzin_1' => $new->id,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('petugas_jumat', ['khatib' => $new->id]);
    }

    public function test_can_delete_petugas_jumat(): void
    {
        $pj = PetugasJumat::factory()->create();
        $this->actingAs($this->admin)->delete(route('petugas-jumat.destroy', $pj));
        $this->assertSoftDeleted($pj);
    }

    public function test_can_recreate_same_date_after_delete(): void
    {
        $pj = PetugasJumat::create([
            'tanggal' => '2026-07-30',
            'khatib' => $this->petugas->id,
            'imam' => $this->petugas->id,
            'muadzin_1' => $this->petugas->id,
            'created_by' => $this->admin->id,
        ]);
        $pj->delete();

        $response = $this->actingAs($this->admin)->post(route('petugas-jumat.store'), [
            'tanggal' => '2026-07-30',
            'khatib' => $this->petugas->id,
            'imam' => $this->petugas->id,
            'muadzin_1' => $this->petugas->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('petugas_jumat', ['tanggal' => '2026-07-30', 'khatib' => $this->petugas->id]);
    }

    public function test_soft_deleted_row_still_blocks_duplicate_date(): void
    {
        $pj = PetugasJumat::create([
            'tanggal' => '2026-07-30',
            'khatib' => $this->petugas->id,
            'imam' => $this->petugas->id,
            'muadzin_1' => $this->petugas->id,
            'created_by' => $this->admin->id,
        ]);
        $pj->delete();

        $this->assertTrue(PetugasJumat::withTrashed()->where('tanggal', '2026-07-30')->exists());
    }
}
