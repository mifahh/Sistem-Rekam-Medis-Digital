<?php

namespace Database\Seeders;

use App\Models\MasterJenisHewan;
use Illuminate\Database\Seeder;

class MasterJenisHewanSeeder extends Seeder
{
    public function run(): void
    {
        MasterJenisHewan::create(['nama_jenis' => 'Anjing']);
        MasterJenisHewan::create(['nama_jenis' => 'Kucing']);
        MasterJenisHewan::create(['nama_jenis' => 'Burung']);
        MasterJenisHewan::create(['nama_jenis' => 'Kelinci']);
    }
}
