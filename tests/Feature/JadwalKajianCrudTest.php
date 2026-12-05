<?php

namespace Tests\Feature;

use App\Models\JadwalKajian;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalKajianCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_can_create_kajian_with_registered_petugas(): void
    {
        $petugas = Petugas::create(['nama' => 'Ustadz Ahmad']);

        $response = $this->actingAs($this->admin)->post(route('jadwal-kajian.store'), [
            'petugas_id' => $petugas->id,
            'materi' => 'Tafsir Al-Qur\'an',
            'waktu' => '19:30',
        ]);

        $response->assertRedirect(route('jadwal-kajian.index'));
        $this->assertDatabaseHas('jadwal_kajian', [
            'petugas_id' => $petugas->id,
            'ustadz_custom' => null,
            'materi' => 'Tafsir Al-Qur\'an',
        ]);
    }

    public function test_can_create_kajian_with_custom_unregistered_speaker(): void
    {
        $response = $this->actingAs($this->admin)->post(route('jadwal-kajian.store'), [
            'petugas_id' => 'custom',
            'ustadz_custom' => 'Ustadz Dr. Abdullah (Penceramah Tamu)',
            'materi' => 'Fiqih Muamalah',
            'waktu' => '20:00',
        ]);

        $response->assertRedirect(route('jadwal-kajian.index'));
        $this->assertDatabaseHas('jadwal_kajian', [
            'petugas_id' => null,
            'ustadz_custom' => 'Ustadz Dr. Abdullah (Penceramah Tamu)',
            'materi' => 'Fiqih Muamalah',
        ]);
    }

    public function test_can_update_kajian_to_custom_speaker(): void
    {
        $petugas = Petugas::create(['nama' => 'Ustadz Budi']);
        $kajian = JadwalKajian::create([
            'petugas_id' => $petugas->id,
            'materi' => 'Materi Lama',
            'waktu' => '18:30',
        ]);

        $response = $this->actingAs($this->admin)->put(route('jadwal-kajian.update', $kajian->id), [
            'petugas_id' => 'custom',
            'ustadz_custom' => 'Ustadz Tamu Luar',
            'materi' => 'Materi Baru',
            'waktu' => '18:30',
        ]);

        $response->assertRedirect(route('jadwal-kajian.index'));
        $this->assertDatabaseHas('jadwal_kajian', [
            'id' => $kajian->id,
            'petugas_id' => null,
            'ustadz_custom' => 'Ustadz Tamu Luar',
            'materi' => 'Materi Baru',
        ]);
    }

    public function test_api_returns_custom_speaker_name(): void
    {
        JadwalKajian::create([
            'petugas_id' => null,
            'ustadz_custom' => 'Ustadz H. Syamsuddin',
            'materi' => 'Akhlak Mulia',
            'waktu' => '19:00',
        ]);

        $response = $this->postJson('/api/kajian');
        $response->assertStatus(200);
        $response->assertSee('Ustadz H. Syamsuddin');
    }
}
