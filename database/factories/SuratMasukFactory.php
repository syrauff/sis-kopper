<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SuratMasuk>
 */
class SuratMasukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_surat' => fake()->company().'/'.fake()->randomNumber(3).'/'.fake()->month().'/'.fake()->year(),
            'tanggal_surat' => fake()->dateTimeBetween('-6 months', 'now'),
            'tanggal_diterima' => fake()->dateTimeBetween('-6 months', 'now'),
            'pengirim' => fake()->company(),
            'perihal' => fake()->sentence(8),
            'status' => fake()->randomElement(['Diterima', 'Pending']),
            'nomor_agenda' => fake()->randomNumber(3, true),
            'alamat_pengirim' => fake()->address(),
            'alamat_penerima' => 'Yth. Kepala Dinas',
            'keterangan' => fake()->paragraph(1),
        ];
    }
}
