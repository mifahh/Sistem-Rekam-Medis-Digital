<?php

namespace Database\Seeders;

use App\Models\MasterJenisHewan;
use Illuminate\Database\Seeder;

class MasterJenisHewanSeeder extends Seeder
{
    public function run(): void
    {
        foreach(['Anjing', 'Kucing', 'Burung', 'Kelinci'] as $jenis) {
            MasterJenisHewan::create([
                'nama_jenis' => $jenis,
            ]);
        }
    }
}
