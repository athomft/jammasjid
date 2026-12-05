<?php

namespace Database\Factories;

use App\Models\PerwaktuShalat;
use Illuminate\Database\Eloquent\Factories\Factory;

class PerwaktuShalatFactory extends Factory
{
    protected $model = PerwaktuShalat::class;

    public function definition(): array
    {
        return [];
    }

    public function subuh(): static
    {
        return $this->state(fn () => [
            'nama' => 'Subuh',
            'jeda_iqomah' => 10,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ]);
    }

    public function dzuhur(): static
    {
        return $this->state(fn () => [
            'nama' => 'Dzuhur',
            'jeda_iqomah' => 10,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ]);
    }

    public function ashar(): static
    {
        return $this->state(fn () => [
            'nama' => 'Ashar',
            'jeda_iqomah' => 10,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ]);
    }

    public function maghrib(): static
    {
        return $this->state(fn () => [
            'nama' => 'Maghrib',
            'jeda_iqomah' => 5,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ]);
    }

    public function isya(): static
    {
        return $this->state(fn () => [
            'nama' => 'Isya',
            'jeda_iqomah' => 10,
            'jeda_layar_mati' => 5,
            'penyesuaian' => 2,
        ]);
    }
}
