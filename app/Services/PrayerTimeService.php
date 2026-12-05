<?php

namespace App\Services;

use App\Models\PerwaktuShalat;
use App\Models\WaktuShalatSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class PrayerTimeService
{
    private int $cacheMinutes = 60;

    public function calculate(): array
    {
        $cacheKey = 'prayer_times_'.date('Y-m-d');

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheMinutes), function () {
            return $this->calculateFresh();
        });
    }

    public function clearCache(): void
    {
        $cacheKey = 'prayer_times_'.date('Y-m-d');
        Cache::forget($cacheKey);
    }

    private function calculateFresh(): array
    {
        $settings = WaktuShalatSetting::first();
        if (! $settings) {
            return ['subuh' => '00:00', 'terbit' => '00:00', 'dzuhur' => '00:00', 'ashar' => '00:00', 'maghrib' => '00:00', 'isya' => '00:00'];
        }

        $J = (int) date('z');
        $H = (float) $settings->ketinggian_laut;
        $Gd = (float) $settings->sudut_fajar;
        $Gn = (float) $settings->sudut_malam;
        $B = (float) $settings->latitude;
        $L = (float) $settings->longitude;
        $TZ = (float) $settings->time_zone;
        $Sh = (float) $settings->mazhab;

        $adjustments = PerwaktuShalat::orderBy('id')->get();
        $adj = [];
        foreach ($adjustments as $a) {
            $adj[$a->nama] = (int) $a->penyesuaian;
        }

        $beta = 2 * pi() * $J / 365;
        $D = (180 / pi()) * (0.006918 - (0.399912 * cos($beta)) + (0.070257 * sin($beta)) - (0.006758 * cos(2 * $beta)) + (0.000907 * sin(2 * $beta)) - (0.002697 * cos(3 * $beta)) + (0.001480 * sin(3 * $beta)));
        $T = 229.18 * (0.000075 + (0.001868 * cos($beta)) - (0.032077 * sin($beta)) - (0.014615 * cos(2 * $beta)) - (0.040849 * sin(2 * $beta)));
        $R = 15 * $TZ;

        $Z = 12 + (($R - $L) / 15) - ($T / 60);
        $U = (180 / (15 * pi())) * $this->normalizedAcos((sin((-0.8333 - 0.0347 * $this->sign($H) * sqrt(abs($H))) * (pi() / 180)) - sin($D * (pi() / 180)) * sin($B * (pi() / 180))) / (cos($D * (pi() / 180)) * cos($B * (pi() / 180))));
        $Vd = (180 / (15 * pi())) * $this->normalizedAcos((-sin($Gd * (pi() / 180)) - sin($D * (pi() / 180)) * sin($B * (pi() / 180))) / (cos($D * (pi() / 180)) * cos($B * (pi() / 180))));
        $Vn = (180 / (15 * pi())) * $this->normalizedAcos((-sin($Gn * (pi() / 180)) - sin($D * (pi() / 180)) * sin($B * (pi() / 180))) / (cos($D * (pi() / 180)) * cos($B * (pi() / 180))));
        $W = (180 / (15 * pi())) * $this->normalizedAcos((sin(atan(1 / ($Sh + tan(abs($B - $D) * pi() / 180)))) - sin($D * pi() / 180) * sin($B * pi() / 180)) / (cos($D * pi() / 180) * cos($B * pi() / 180)));

        $data['subuh'] = $this->applyAdjustment($this->decToTime($Z - $Vd), $adj['Subuh'] ?? 0);
        $data['terbit'] = $this->applyAdjustment($this->decToTime($Z - $U), $adj['Terbit'] ?? 0);
        $data['dzuhur'] = $this->applyAdjustment($this->decToTime($Z), $adj['Dzuhur'] ?? 0);
        $data['ashar'] = $this->applyAdjustment($this->decToTime($Z + $W), $adj['Ashar'] ?? 0);
        $data['maghrib'] = $this->applyAdjustment($this->decToTime($Z + $U), $adj['Maghrib'] ?? 0);
        $data['isya'] = $this->applyAdjustment($this->decToTime($Z + $Vn), $adj['Isya'] ?? 0);

        return $data;
    }

    private function sign($x): float
    {
        return $x == 0 ? 0 : $x / abs($x);
    }

    private function normalizedAcos($x): float
    {
        return acos(max(-1, min(1, $x)));
    }

    private function decToTime($dec): string
    {
        return gmdate('H:i:s', (int) floor($dec * 3600));
    }

    private function applyAdjustment($time, $minutes): string
    {
        $dt = Carbon::createFromFormat('Y-m-d H:i:s', date('Y-m-d').' '.$time);
        $dt->addMinutes($minutes);

        return $dt->format('H:i:s');
    }

    public function getPrayerTimesWithDate(): array
    {
        $times = $this->calculate();
        $today = date('Y-m-d');

        return [
            'subuh' => $today.' '.substr($times['subuh'], 0, 5).':00',
            'terbit' => $today.' '.substr($times['terbit'], 0, 5).':00',
            'dzuhur' => $today.' '.substr($times['dzuhur'], 0, 5).':00',
            'ashar' => $today.' '.substr($times['ashar'], 0, 5).':00',
            'maghrib' => $today.' '.substr($times['maghrib'], 0, 5).':00',
            'isya' => $today.' '.substr($times['isya'], 0, 5).':00',
        ];
    }
}
