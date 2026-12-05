<?php

namespace Tests\Feature;

use App\Models\PerwaktuShalat;
use App\Models\WaktuShalatSetting;
use App\Services\PrayerTimeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrayerTimeIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private PrayerTimeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(PrayerTimeService::class);
    }

    public function test_returns_defaults_when_no_settings(): void
    {
        $result = $this->service->calculate();

        $this->assertEquals('00:00', $result['subuh']);
        $this->assertEquals('00:00', $result['isya']);
    }

    public function test_returns_times_with_valid_settings(): void
    {
        WaktuShalatSetting::factory()->create();

        $result = $this->service->calculate();

        $this->assertArrayHasKey('subuh', $result);
        $this->assertArrayHasKey('terbit', $result);
        $this->assertArrayHasKey('dzuhur', $result);
        $this->assertArrayHasKey('ashar', $result);
        $this->assertArrayHasKey('maghrib', $result);
        $this->assertArrayHasKey('isya', $result);
        $this->assertNotEquals('00:00', $result['dzuhur']);
    }

    public function test_times_are_in_chronological_order(): void
    {
        WaktuShalatSetting::factory()->create();
        PerwaktuShalat::factory()->subuh()->create();
        PerwaktuShalat::factory()->dzuhur()->create();
        PerwaktuShalat::factory()->ashar()->create();
        PerwaktuShalat::factory()->maghrib()->create();
        PerwaktuShalat::factory()->isya()->create();

        $result = $this->service->calculate();

        $order = ['subuh', 'terbit', 'dzuhur', 'ashar', 'maghrib', 'isya'];
        $prev = '00:00';
        foreach ($order as $key) {
            $this->assertGreaterThanOrEqual($prev, $result[$key]);
            $prev = $result[$key];
        }
    }

    public function test_apply_adjustments(): void
    {
        WaktuShalatSetting::factory()->create();
        PerwaktuShalat::factory()->dzuhur()->create(['penyesuaian' => 10]);

        $result = $this->service->calculate();

        $this->assertNotEquals('00:00', $result['dzuhur']);
    }
}
