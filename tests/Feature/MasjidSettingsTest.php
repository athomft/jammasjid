<?php

namespace Tests\Feature;

use App\Models\Masjid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class MasjidSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_masjid_page_requires_authentication(): void
    {
        $this->get(route('pengaturan.masjid'))->assertRedirect('/login');
    }

    public function test_masjid_page_loads(): void
    {
        Masjid::factory()->create(['nama' => 'Test Mosque']);
        $response = $this->actingAs($this->admin)->get(route('pengaturan.masjid'));
        $response->assertStatus(200);
        $response->assertSee('Test Mosque');
    }

    public function test_can_update_masjid(): void
    {
        $masjid = Masjid::factory()->create();
        $response = $this->actingAs($this->admin)->post(route('pengaturan.masjid.update'), [
            'nama' => 'Updated Mosque',
            'alamat' => 'New Address',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('masjid', ['nama' => 'Updated Mosque', 'alamat' => 'New Address']);
    }

    public function test_update_requires_nama(): void
    {
        Masjid::factory()->create();
        $response = $this->actingAs($this->admin)->post(route('pengaturan.masjid.update'), [
            'nama' => '',
        ]);
        $response->assertSessionHasErrors(['nama']);
    }

    public function test_masjid_update_flushes_front_cache(): void
    {
        Masjid::factory()->create(['nama' => 'Old Mosque']);
        Cache::put('front.masjid.v2', ['nama' => 'Cached', 'alamat' => 'x'], 60);

        $this->actingAs($this->admin)->post(route('pengaturan.masjid.update'), [
            'nama' => 'New Mosque',
            'alamat' => '',
        ]);

        $this->assertNull(Cache::get('front.masjid.v2'));
    }

    public function test_front_display_renders_multiline_alamat(): void
    {
        Masjid::factory()->create([
            'nama' => 'Masjid Raya',
            'alamat' => "Jl. Merdeka No. 1\nKota Jakarta",
        ]);

        $response = $this->get(route('front.index'));
        $response->assertStatus(200);
        $response->assertSee('Jl. Merdeka No. 1<br />', false);
    }
}
