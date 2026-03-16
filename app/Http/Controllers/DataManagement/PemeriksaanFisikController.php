<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\MasterPemeriksaanFisik;
use Illuminate\Http\Request;

class PemeriksaanFisikController extends Controller
{
    /**
     * Store newly created pemeriksaan fisik in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_pemeriksaan_fisik' => 'required|string|max:255',
            ], [
                'nama_pemeriksaan_fisik.required' => 'Nama pemeriksaan fisik wajib diisi',
            ]);

            $name = ucwords(strtolower(trim($validated['nama_pemeriksaan_fisik'])));
            $existing = MasterPemeriksaanFisik::where('nama_pemeriksaan_fisik', $name)->first();
            
            if ($existing) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pemeriksaan fisik sudah ada',
                    'pemeriksaan_fisik' => $existing,
                ], 200);
            }

            $pemeriksaanFisik = MasterPemeriksaanFisik::create([
                'nama_pemeriksaan_fisik' => $name,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data pemeriksaan fisik berhasil ditambahkan',
                'pemeriksaan_fisik' => $pemeriksaanFisik,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }
}
