<?php

namespace Tests\Feature;

use App\Models\Masjid;
use App\Models\WaktuShalatSetting;
use App\Services\PrayerTimeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FrontPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_masjid_name(): void
    {
        Masjid::create(['nama' => 'Masjid Agung', 'alamat' => 'Jl. Utama']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Masjid Agung');
    }

    public function test_home_page_does_not_expose_display_token(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $this->assertStringNotContainsString('DISPLAY_API_TOKEN', $response->getContent());
    }

    public function test_adzan_page_renders_countdown(): void
    {
        $this->get('/adzan/dzuhur')
            ->assertOk()
            ->assertSee('Menunggu Adzan');
    }

    public function test_adzan_route_rejects_invalid_slug(): void
    {
        $this->get('/adzan/not-a-prayer')->assertNotFound();
    }

    public function test_iqomah_route_rejects_invalid_slug(): void
    {
        $this->get('/iqomah/bogus')->assertNotFound();
    }

    public function test_blackscreen_page_renders(): void
    {
        $this->get('/blackscreen')->assertOk();
    }

    public function test_jumat_page_renders(): void
    {
        $this->get('/jumat')->assertOk();
    }

    public function test_home_page_renders_seeded_prayer_settings(): void
    {
        Cache::flush();
        app(PrayerTimeService::class)->clearCache();

        Masjid::create(['nama' => 'Masjid Jami\'', 'alamat' => 'Jl. Contoh']);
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

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee("Masjid Jami'");
        $response->assertSee('ashar:');

        $content = $response->getContent();
        preg_match("/dzuhur:\s*'(\d{4}-\d{2}-\d{2} \d{2}:\d{2})/", $content, $dzuhur);
        preg_match("/ashar:\s*'(\d{4}-\d{2}-\d{2} \d{2}:\d{2})/", $content, $ashar);

        $this->assertArrayHasKey(1, $dzuhur, 'Dzuhur time must be rendered');
        $this->assertArrayHasKey(1, $ashar, 'Ashar time must be rendered');
        $this->assertGreaterThan(
            strtotime($dzuhur[1]),
            strtotime($ashar[1]),
            'Ashar must be rendered after Dzuhur'
        );
    }

    public function test_adzan_page_renders_with_seeded_prayer_settings(): void
    {
        Cache::flush();
        app(PrayerTimeService::class)->clearCache();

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

        $this->get('/adzan/dzuhur')->assertOk();
    }
}
