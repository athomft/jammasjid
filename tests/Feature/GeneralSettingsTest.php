<?php

namespace Tests\Feature;

use App\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeneralSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_general_page_requires_authentication(): void
    {
        $this->get(route('pengaturan.general'))->assertRedirect('/login');
    }

    public function test_general_page_loads(): void
    {
        GeneralSetting::factory()->create(['nama' => 'Background', 'status' => '1']);
        $response = $this->actingAs($this->admin)->get(route('pengaturan.general'));
        $response->assertStatus(200);
        $response->assertSee('Background');
    }

    public function test_can_toggle_setting_status(): void
    {
        $setting = GeneralSetting::factory()->create(['nama' => 'Teks Berjalan', 'status' => '0']);
        $this->actingAs($this->admin)->post(route('pengaturan.general.status', $setting));
        $this->assertDatabaseHas('general_settings', ['id' => $setting->id, 'status' => '1']);
    }

    public function test_can_toggle_setting_status_back(): void
    {
        $setting = GeneralSetting::factory()->create(['nama' => 'Teks Berjalan', 'status' => '1']);
        $this->actingAs($this->admin)->post(route('pengaturan.general.status', $setting));
        $this->assertDatabaseHas('general_settings', ['id' => $setting->id, 'status' => '0']);
    }
}
