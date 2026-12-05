<?php

namespace Database\Factories;

use App\Models\JadwalImam;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalImamFactory extends Factory
{
    protected $model = JadwalImam::class;

    public function definition(): array
    {
        return [
            'hari' => fake()->dayOfWeek(),
        ];
    }
}
