<?php

namespace Database\Factories;

use App\Models\WaktuShalatSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

class WaktuShalatSettingFactory extends Factory
{
    protected $model = WaktuShalatSetting::class;

    public function definition(): array
    {
        return [
            'timezone' => 'Asia/Jakarta',
            'latitude' => '-6.2088',
            'longitude' => '106.8456',
            'ketinggian_laut' => '50',
            'sudut_fajar' => '20',
            'sudut_malam' => '18',
            'time_zone' => '7',
            'mazhab' => '1',
            'updated_by' => null,
        ];
    }
}
