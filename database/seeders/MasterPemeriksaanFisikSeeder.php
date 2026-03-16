<?php

namespace Database\Seeders;

use App\Models\MasterPemeriksaanFisik;
use Illuminate\Database\Seeder;

class MasterPemeriksaanFisikSeeder extends Seeder
{
    public function run(): void
    {
        // Master pemeriksaan fisik
        foreach (['Intergumentary', 'Otic', 'Opthalmic', 'Musculoscheletal', 'Nervous', 'Cardiovascular', 'Respiratory', 'Digestive', 'Limphatic', 'Reproductive', 'Urinary'] as $nama) {
            MasterPemeriksaanFisik::create(['nama_pemeriksaan_fisik' => $nama]);
        }
    }
}
