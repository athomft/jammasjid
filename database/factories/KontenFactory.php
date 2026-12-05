<?php

namespace Database\Factories;

use App\Models\Konten;
use Illuminate\Database\Eloquent\Factories\Factory;

class KontenFactory extends Factory
{
    protected $model = Konten::class;

    public function definition(): array
    {
        return [
            'posisi' => '1',
            'teks' => fake()->sentence(),
            'status' => '1',
        ];
    }
}
