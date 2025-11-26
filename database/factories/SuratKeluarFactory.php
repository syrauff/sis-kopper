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
            'nomor_surat' => '500/'.fake()->randomNumber(3).'/SK/'.fake()->year(),
            'tanggal_surat' => fake()->dateTimeBetween('-6 months', 'now'),
            'tujuan' => fake()->company(),
            'alamat_penerima' => fake()->address(),
            'perihal' => fake()->sentence(7),
            'keterangan' => fake()->sentence(2),
            'status' => fake()->randomElement(['Draft', 'Terkirim']),
        ];
    }
}
