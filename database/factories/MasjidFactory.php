<?php

namespace Database\Factories;

use App\Models\Masjid;
use Illuminate\Database\Eloquent\Factories\Factory;

class MasjidFactory extends Factory
{
    protected $model = Masjid::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->company() . ' Mosque',
            'alamat' => fake()->address(),
            'tema' => '0',
        ];
    }
}
