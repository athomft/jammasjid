<?php

namespace Database\Factories;

use App\Models\PetugasJumat;
use Illuminate\Database\Eloquent\Factories\Factory;

class PetugasJumatFactory extends Factory
{
    protected $model = PetugasJumat::class;

    public function definition(): array
    {
        return [
            'tanggal' => fake()->unique()->date(),
            'khatib' => \App\Models\Petugas::factory(),
            'imam' => \App\Models\Petugas::factory(),
            'muadzin_1' => \App\Models\Petugas::factory(),
            'created_by' => null,
        ];
    }
}
