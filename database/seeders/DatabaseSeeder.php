<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

       User::factory()->create([
          'name' => 'silky',
          'email' => 'silky@example.com',
          'password' => Hash::make('password')

        ]);

        // Akun admin toko bunga (login: admin@florelle.test / password)
        User::factory()->create([
            'name' => 'Admin Florelle',
            'email' => 'admin@florelle.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->call([
            ProfilPerusahaanSeeder::class,
            ProdukSeeder::class,
            ArtikelSeeder::class,
            GaleriSeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
