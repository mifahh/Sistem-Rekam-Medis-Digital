<?php

namespace Database\Seeders;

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
        User::factory(10)->create();
        $this->call(MasterJenisHewanSeeder::class);
    }
}
