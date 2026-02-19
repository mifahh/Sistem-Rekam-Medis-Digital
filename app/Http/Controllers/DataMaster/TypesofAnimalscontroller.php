<?php

namespace App\Http\Controllers\DataMaster;

use App\Http\Controllers\Controller;
use App\Models\MasterJenisHewan;
use Illuminate\Http\Request;

class TypesofAnimalscontroller extends Controller
{
    /**
     * newly created species in storage.
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255|unique:master_jenis_hewan,nama_jenis|regex:/^[A-Za-z\s]+$/',
        ], [
            'nama_jenis.required' => 'Nama jenis hewan tidak boleh kosong',
            'nama_jenis.unique' => 'Nama jenis hewan sudah terdaftar',
            'nama_jenis.max' => 'Nama jenis hewan tidak boleh lebih dari 255 karakter',
            'nama_jenis.regex' => 'Nama jenis hewan hanya boleh berisi huruf dan spasi',
        ]);

        try {
            $species = MasterJenisHewan::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Jenis hewan berhasil ditambahkan',
                'species_id' => $species->id,
                'species' => $species
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan jenis hewan baru'
            ], 500);
        }
    }
}
