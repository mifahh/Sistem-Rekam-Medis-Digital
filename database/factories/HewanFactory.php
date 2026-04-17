<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hewan>
 */
class HewanFactory extends Factory
{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {        
        return [
            'pemilik_id' => \App\Models\Pemilik::factory(),
            'jenis_id' => \App\Models\MasterJenisHewan::factory(),
            'nama_hewan' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['Jantan', 'Betina']),
            'usia' => fake()->numberBetween(0, 20),
            'ciri_fisik' => fake()->sentence(3),
            'is_active' => 1,
        ];
    }
}
