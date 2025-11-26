<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Disposisi>
 */
class DisposisiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'diteruskan_kepada' => fake()->randomElements(
                ['SEKRETARIS', 'KEPALA BIDANG KOPERASI', 'KEPALA BIDANG UMKM'], fake()->numberBetween(1, 2)
            ),
            'instruksi' => fake()->randomElements(
                ['TELAAH/BERI PENJELASAN/SARAN', 'PROSES LEBIH LANJUT', 'FILE SIMPAN'], fake()->numberBetween(1, 2)
            ),
            'catatan' => fake()->sentence(),
            'tanggal_disposisi' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
