<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SuratSpt>
 */
class SuratSptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_spt' => '090/'.fake()->randomNumber(3).'/SPT/'.fake()->year(),
            'tanggal_surat' => fake()->dateTimeBetween('-6 months', 'now'),
            'tujuan' => fake()->city(),
            'maksud_perjalanan' => 'Rapat Koordinasi ' . fake()->sentence(3),
            'pegawai_diperintahkan' => fake()->name() . "\n" . fake()->name(),
            'lama_perjalanan' => fake()->numberBetween(2, 5) . ' hari',
            'status' => fake()->randomElement(['Draft', 'Selesai']),
        ];
    }
}
