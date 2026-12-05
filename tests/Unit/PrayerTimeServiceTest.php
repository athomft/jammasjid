<?php

namespace Tests\Unit;

use App\Models\WaktuShalatSetting;
use App\Services\PrayerTimeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrayerTimeServiceTest extends TestCase
{
    use RefreshDatabase;

    private PrayerTimeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        WaktuShalatSetting::create([
            'timezone' => 'Asia/Jakarta',
            'latitude' => '-6.200000',
            'longitude' => '106.816666',
            'ketinggian_laut' => '50',
            'sudut_fajar' => '20',
            'sudut_malam' => '18',
            'time_zone' => '7',
            'mazhab' => 'Syafi\'i',
        ]);
        $this->service = $this->app->make(PrayerTimeService::class);
    }

    public function test_calculate_returns_all_prayer_times(): void
    {
        $result = $this->service->calculate();

        $expectedKeys = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya', 'terbit'];
        foreach ($expectedKeys as $key) {
            $this->assertArrayHasKey($key, $result, "Missing key: $key");
            $this->assertIsString($result[$key], "Key $key should be a string");
        }
    }

    public function test_prayer_times_are_in_chronological_order(): void
    {
        $result = $this->service->calculate();

        $times = [
            strtotime($result['subuh']),
            strtotime($result['dzuhur']),
            strtotime($result['ashar']),
            strtotime($result['maghrib']),
            strtotime($result['isya']),
        ];

        for ($i = 1; $i < count($times); $i++) {
            $this->assertGreaterThanOrEqual(
                $times[$i - 1],
                $times[$i],
                "Prayer times are not in chronological order at position $i"
            );
        }
    }

    public function test_terbit_is_between_subuh_and_dzuhur(): void
    {
        $result = $this->service->calculate();

        $subuh = strtotime($result['subuh']);
        $terbit = strtotime($result['terbit']);
        $dzuhur = strtotime($result['dzuhur']);

        $this->assertGreaterThanOrEqual($subuh, $terbit);
        $this->assertGreaterThanOrEqual($terbit, $dzuhur);
    }

    public function test_seeded_coordinates_produce_asar_between_dzuhur_and_maghrib(): void
    {
        WaktuShalatSetting::query()->delete();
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
        $this->service->clearCache();

        $result = $this->service->calculate();

        $dzuhur = strtotime($result['dzuhur']);
        $ashar = strtotime($result['ashar']);
        $maghrib = strtotime($result['maghrib']);

        $this->assertGreaterThan($dzuhur, $ashar, 'Ashar must be after Dzuhur');
        $this->assertGreaterThan($ashar, $maghrib, 'Ashar must be before Maghrib');
    }
}
