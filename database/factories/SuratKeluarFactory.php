<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SuratKeluar>
 */
class SuratKeluarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_surat' => fake()->randomNumber(3),
            'tanggal_surat' => fake()->dateTimeBetween('-6 months', 'now'),
            'tujuan' => fake()->company(),
            'perihal' => fake()->sentence(7),
            'keterangan' => fake()->sentence(2),
        ];
    }
}
