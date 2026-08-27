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
        //super admin 1
        User::factory()->create([
            'nama_lengkap' => 'Fahmi Super Admin 1',
            'email' => 'fahmigamer86@gmail.com',
            'password'=> bcrypt('password'),
            'role' => 'super_admin',
            'nomor_telepon' => fake()->phoneNumber(),
            'is_active' => 1,
            'email_verified_at' => now(),
        ]);

        //super admin 2
        User::factory()->create([
            'nama_lengkap' => 'Fahmi Super Admin 2',
            'email' => 'fahmirizkyanto3@gmail.com',
            'password'=> bcrypt('password'),
            'role' => 'super_admin',
            'nomor_telepon' => '088230876418',
            'is_active' => 1,
            'email_verified_at' => now(),
        ]);

        // account for testing
        User::factory()->create([
            'nama_lengkap' => 'Fahmi',
            'email' => 'funmii77@gmail.com',
            'password'=> bcrypt('password'),
            'role' => 'dokter',
            'nomor_telepon' => fake()->phoneNumber(),
            'is_active' => 1,
            'email_verified_at' => now(),
        ]);

                // account for testing
        User::factory()->create([
            'nama_lengkap' => 'Fahmi staff',
            'email' => 'fahmir@student.telkomuniversity.ac.id',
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
