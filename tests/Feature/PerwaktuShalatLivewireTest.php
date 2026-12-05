<?php

namespace Tests\Feature;

use App\Livewire\PerwaktuShalat;
use App\Models\PerwaktuShalat as PerwaktuShalatModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class PerwaktuShalatLivewireTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    private function makeRow(array $overrides = []): PerwaktuShalatModel
    {
        return PerwaktuShalatModel::create(array_merge([
            'nama' => 'Subuh',
            'jeda_iqomah' => 10,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ], $overrides));
    }

    public function test_save_edit_clears_prayer_cache(): void
    {
        $this->actingAs($this->admin);
        $row = $this->makeRow();
        Cache::put('prayer_times_'.date('Y-m-d'), ['subuh' => '04:00:00'], 60);

        Livewire::test(PerwaktuShalat::class)
            ->set('editValue', '3')
            ->call('saveEdit', $row->id, 'penyesuaian');

        $this->assertNull(Cache::get('prayer_times_'.date('Y-m-d')));
        $this->assertDatabaseHas('perwaktu_shalat', ['id' => $row->id, 'penyesuaian' => '3']);
    }

    public function test_save_edit_allows_negative_penyesuaian(): void
    {
        $this->actingAs($this->admin);
        $row = $this->makeRow();

        Livewire::test(PerwaktuShalat::class)
            ->set('editValue', '-1')
            ->call('saveEdit', $row->id, 'penyesuaian');

        $this->assertDatabaseHas('perwaktu_shalat', ['id' => $row->id, 'penyesuaian' => '-1']);
    }

    public function test_save_edit_rejects_negative_jeda(): void
    {
        $this->actingAs($this->admin);
        $row = $this->makeRow();

        Livewire::test(PerwaktuShalat::class)
            ->set('editValue', '-5')
            ->call('saveEdit', $row->id, 'jeda_iqomah')
            ->assertHasErrors(['editValue']);
    }

    public function test_save_edit_rejects_unknown_field(): void
    {
        $this->actingAs($this->admin);
        $row = $this->makeRow(['penyesuaian' => 5]);

        Livewire::test(PerwaktuShalat::class)
            ->set('editValue', '1')
            ->call('saveEdit', $row->id, 'nama')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('perwaktu_shalat', ['id' => $row->id, 'penyesuaian' => 5]);
    }
}
