<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WaktuShalatSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WaktuShalatSettingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    private function seededSetting(): void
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
            'updated_by' => 1,
        ]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'latitude' => '-6.2',
            'longitude' => '106.8',
            'ketinggian_laut' => '50',
            'sudut_fajar' => '20',
            'sudut_malam' => '18',
            'time_zone' => '7',
            'mazhab' => '1',
        ], $overrides);
    }

    public function test_page_requires_authentication(): void
    {
        $this->get(route('pengaturan.waktu-shalat'))->assertRedirect('/login');
    }

    public function test_page_loads_with_current_values(): void
    {
        $this->seededSetting();
        $response = $this->actingAs($this->admin)->get(route('pengaturan.waktu-shalat'));
        $response->assertStatus(200);
        $response->assertSee('-6.2088');
        $response->assertSee('106.8456');
    }

    public function test_can_update_setting(): void
    {
        $this->seededSetting();
        $response = $this->actingAs($this->admin)->post(route('pengaturan.waktu-shalat.update'), $this->validPayload([
            'latitude' => '-6.5',
            'longitude' => '110.5',
            'mazhab' => '2',
        ]));
        $response->assertRedirect();
        $this->assertDatabaseHas('waktu_shalat_settings', [
            'latitude' => '-6.5',
            'longitude' => '110.5',
            'mazhab' => '2',
        ]);
    }

    public function test_update_clears_prayer_cache(): void
    {
        $this->seededSetting();
        Cache::put('prayer_times_'.date('Y-m-d'), ['subuh' => '04:00:00'], 60);

        $this->actingAs($this->admin)->post(route('pengaturan.waktu-shalat.update'), $this->validPayload());

        $this->assertNull(Cache::get('prayer_times_'.date('Y-m-d')));
    }

    public function test_update_rejects_out_of_range_latitude(): void
    {
        $this->seededSetting();
        $response = $this->actingAs($this->admin)->post(route('pengaturan.waktu-shalat.update'), $this->validPayload([
            'latitude' => '95',
        ]));
        $response->assertSessionHasErrors(['latitude']);
    }

    public function test_update_rejects_invalid_mazhab(): void
    {
        $this->seededSetting();
        $response = $this->actingAs($this->admin)->post(route('pengaturan.waktu-shalat.update'), $this->validPayload([
            'mazhab' => '5',
        ]));
        $response->assertSessionHasErrors(['mazhab']);
    }

    public function test_update_requires_latitude(): void
    {
        $this->seededSetting();
        $response = $this->actingAs($this->admin)->post(route('pengaturan.waktu-shalat.update'), $this->validPayload([
            'latitude' => '',
        ]));
        $response->assertSessionHasErrors(['latitude']);
    }
}
