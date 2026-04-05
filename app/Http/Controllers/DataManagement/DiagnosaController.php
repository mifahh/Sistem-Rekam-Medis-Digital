<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\MasterDiagnosa;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    /**
     * Store newly created diagnosa in storage.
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
                'nama_diagnosa' => 'required|string|max:255',
                'deskripsi' => 'nullable|string|max:255',
            ], $messages);

            $name = ucwords(strtolower(trim($validated['nama_diagnosa'])));
            $existing = MasterDiagnosa::where('nama_diagnosa', $name)->first();


            $diagnosa = MasterDiagnosa::updateOrCreate([
                'nama_diagnosa' => $name,
            ], [
                'deskripsi' => $validated['deskripsi'],
            ]);

            if ($existing) {
                return response()->json([
                    'success' => true,
                    'message' => 'Diagnosa sudah ada',
                    'diagnosa' => $existing,
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data diagnosa berhasil ditambahkan',
                'diagnosa' => $diagnosa,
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
