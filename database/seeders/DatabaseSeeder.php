<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SuratSpt;
use App\Models\Disposisi;
use App\Models\SuratSppd;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\SuratTelaah;
use App\Models\SuratKeputusan;
use App\Models\SuratKeterangan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Kepala Dinas',
            'email' => 'kadis@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'kadis', // Role Kadis
        ]);

        $this->call([
            PegawaiSeeder::class,
        ]);

        // SuratMasuk::factory(50)
        //     ->has(Disposisi::factory()->count(1))
        //     ->create();

        // SuratMasuk::factory(50)->create();

        // SuratKeluar::factory(30)->create();
        // SuratSpt::factory(25)->create();
        // SuratSppd::factory(20)->create();
        // SuratKeputusan::factory(15)->create();
        // SuratKeterangan::factory(30)->create();
        // SuratTelaah::factory(10)->create();
    }
}
