<?php

namespace App\Support;

use Carbon\CarbonInterface;

final class Hari
{
    public const DAYS = [
        'minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu',
    ];

    public const ENGLISH_TO_INDONESIAN = [
        'sunday' => 'minggu',
        'monday' => 'senin',
        'tuesday' => 'selasa',
        'wednesday' => 'rabu',
        'thursday' => 'kamis',
        'friday' => 'jumat',
        'saturday' => 'sabtu',
    ];

    public static function key(CarbonInterface $date): string
    {
        return strtolower($date->locale('id')->isoFormat('dddd'));
    }

    public static function canonicalize(string $day): string
    {
        $key = strtolower(trim($day));

        return self::ENGLISH_TO_INDONESIAN[$key] ?? $key;
    }
}
