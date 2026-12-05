<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class HijriDateService
{
    public array $monthNames = [
        'Muharram', 'Safar', 'Rabiul Awwal', 'Rabiul Akhir',
        'Jumadil Awal', 'Jumadil Akhir', 'Rajab', "Sya'ban",
        'Ramadhan', 'Syawal', 'Dzulkaidah', 'Dzulhijjah',
    ];

    public function toHijriDateString(CarbonInterface $date): string
    {
        $hijri = $this->gregorianToHijri($date);

        return $hijri['day'].' '.$this->monthNames[$hijri['month'] - 1].' '.$hijri['year'].' H';
    }

    public function gregorianToHijri(CarbonInterface $date): array
    {
        $m = (int) $date->format('m');
        $d = (int) $date->format('d');
        $y = (int) $date->format('Y');

        $jd = $this->calToJd($m, $d, $y);

        return $this->jdToHijri($jd);
    }

    private function calToJd(int $m, int $d, int $y): int
    {
        if ($m <= 2) {
            $y--;
            $m += 12;
        }

        $a = intdiv($y, 100);
        $b = 2 - $a + intdiv($a, 4);

        return intdiv((int) (365.25 * ($y + 4716)), 1) + intdiv((int) (30.6001 * ($m + 1)), 1) + $d + $b - 1524;
    }

    private function jdToHijri(int $jd): array
    {
        $jd = $jd - 1948440 + 10632;
        $n = intdiv($jd - 1, 10631);
        $jd = $jd - 10631 * $n + 354;

        $j = (intdiv(10985 - $jd, 5316)) * (intdiv(50 * $jd, 17719)) + (intdiv($jd, 5670)) * (intdiv(43 * $jd, 15238));
        $jd = $jd - (intdiv(30 - $j, 15)) * (intdiv(17719 * $j, 50)) - (intdiv($j, 16)) * (intdiv(15238 * $j, 43)) + 29;

        $m = intdiv(24 * $jd, 709);
        $d = $jd - intdiv(709 * $m, 24);
        $y = 30 * $n + $j - 30;

        return ['month' => $m, 'day' => $d, 'year' => $y];
    }

    public static function from(Carbon $date): string
    {
        return (new self)->toHijriDateString($date);
    }
}
