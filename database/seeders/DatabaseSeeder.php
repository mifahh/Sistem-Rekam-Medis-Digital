<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\Pemilik;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
            ->count(2)
            ->state(fn () => [
                'nama_lengkap' => 'Super Admin',
                'email' => fake()->unique()->safeEmail(),
                'password' => bcrypt('password'),
                'role' => 'super_admin',
                'nomor_telepon' => fake()->phoneNumber(),
                'is_active' => 1,
                'email_verified_at' => now(),
            ])
            ->create();

        // account for testing
        User::factory()->create([
            'nama_lengkap' => 'Fahmi',
            'email' => 'funmii77@gmail.com',
            'password'=> bcrypt('password'),
            'role' => 'staff',
            'nomor_telepon' => fake()->phoneNumber(),
            'is_active' => 1,
            'email_verified_at' => now(),
        ]);

        Pemilik::factory()->count(10)->create();

        $this->call(MasterJenisHewanSeeder::class);
        $this->call(MasterPemeriksaanFisikSeeder::class);
    }
}
