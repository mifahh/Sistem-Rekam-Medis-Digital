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
            $messages = [
                'required' => 'Kolom :attribute wajib diisi',
                'string' => 'Kolom :attribute harus berupa string',
                'max' => 'Kolom :attribute maksimal :max karakter',
            ];
            $validated = $request->validate([
                'nama_pemeriksaan_fisik' => 'required|string|max:255',
                'deskripsi' => 'nullable|string|max:255',
            ], $messages);

            $name = ucwords(strtolower(trim($validated['nama_pemeriksaan_fisik'])));
            $existing = MasterPemeriksaanFisik::where('nama_pemeriksaan_fisik', $name)->first();

            $pemeriksaanFisik = MasterPemeriksaanFisik::updateOrCreate([
                'nama_pemeriksaan_fisik' => $name,
            ], [
                'deskripsi' => $validated['deskripsi'],
            ]);

            if ($existing) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pemeriksaan fisik sudah ada',
                    'pemeriksaan_fisik' => $existing,
                ], 200);
            }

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
