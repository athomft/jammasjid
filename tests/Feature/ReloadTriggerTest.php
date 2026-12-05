<?php

namespace Tests\Feature;

use App\Livewire\KontenTengah;
use App\Livewire\PerwaktuShalat;
use App\Models\Konten;
use App\Models\PerwaktuShalat as PerwaktuShalatModel;
use App\Models\ReloadSetting;
use App\Models\User;
use App\Models\WaktuShalatSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReloadTriggerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        ReloadSetting::create(['status' => '0']);
    }

    public function test_admin_write_sets_reload_flag(): void
    {
        WaktuShalatSetting::create([
            'timezone' => 'Asia/Jakarta',
            'latitude' => '-6.2088',
            'longitude' => '106.8456',
            'ketinggian_laut' => '0',
            'sudut_fajar' => '20.0',
            'sudut_malam' => '18.0',
            'time_zone' => '7',
            'mazhab' => '1',
        ]);

        $this->actingAs($this->admin)
            ->post(route('pengaturan.waktu-shalat.update'), [
                'timezone' => 'Asia/Jakarta',
                'latitude' => '-6.2088',
                'longitude' => '106.8456',
                'ketinggian_laut' => '0',
                'sudut_fajar' => '20.0',
                'sudut_malam' => '18.0',
                'time_zone' => '7',
                'mazhab' => '1',
            ])
            ->assertRedirect();

        $this->post('/api/reload')->assertJson(['status' => true]);

        $this->post('/api/reset-reload')->assertJson(['status' => true]);

        $this->post('/api/reload')->assertJson(['status' => false]);
    }

    public function test_admin_get_does_not_set_reload_flag(): void
    {
        $this->actingAs($this->admin)->get(route('pengaturan.masjid'))->assertOk();

        $this->post('/api/reload')->assertJson(['status' => false]);
    }

    public function test_perwaktu_shalat_livewire_save_triggers_reload(): void
    {
        $this->actingAs($this->admin);
        $row = PerwaktuShalatModel::create([
            'nama' => 'Subuh',
            'jeda_iqomah' => 10,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ]);

        Livewire::test(PerwaktuShalat::class)
            ->set('editValue', '3')
            ->call('saveEdit', $row->id, 'penyesuaian');

        $this->assertSame('1', ReloadSetting::first()->status);
    }

    public function test_konten_toggle_triggers_reload(): void
    {
        $this->actingAs($this->admin);
        $konten = Konten::create([
            'judul' => 'Sambutan',
            'isi' => 'Teks',
            'posisi' => '1',
            'status' => '0',
        ]);

        Livewire::test(KontenTengah::class)
            ->call('toggleStatus', $konten->id);

        $this->assertSame('1', ReloadSetting::first()->status);
    }

    public function test_trigger_creates_row_when_missing(): void
    {
        ReloadSetting::query()->delete();

        ReloadSetting::trigger();

        $this->assertSame('1', ReloadSetting::first()->status);
    }
}
