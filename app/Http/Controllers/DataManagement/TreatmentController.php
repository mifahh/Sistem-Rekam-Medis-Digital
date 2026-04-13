<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\MasterTindakan;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    /**
     * Store newly created treatment in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_tindakan' => 'required|string|max:255',
                'deskripsi' => 'nullable|string|max:500',
                'harga_dasar' => 'required|numeric|min:0',
            ], [
                'nama_tindakan.required' => 'Nama tindakan wajib diisi',
                'harga_dasar.required' => 'Harga wajib diisi',
                'harga_dasar.numeric' => 'Harga harus berupa angka',
                'harga_dasar.min' => 'Harga tidak boleh kurang dari 0',
            ]);

            $validated['nama_tindakan'] = ucwords(strtolower(trim($validated['nama_tindakan'])));
            $treatment = MasterTindakan::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data tindakan berhasil ditambahkan',
                'treatment' => $treatment,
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

    /**
     * Get all treatments data
     */
    public function getAllData()
    {
        try {
            return MasterTindakan::all();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active treatments data
     */
    public function getData()
    {
        try {
            return MasterTindakan::where('is_active', true)->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update treatment data
     */
    public function update(Request $request, MasterTindakan $tindakan)
    {
        try {
            $validated = $request->validate([
                'nama_tindakan' => 'required|string|max:255',
                'deskripsi' => 'nullable|string|max:500',
                'harga_dasar' => 'required|numeric|min:0',
            ], [
                'nama_tindakan.required' => 'Nama tindakan wajib diisi',
                'harga_dasar.required' => 'Harga wajib diisi',
                'harga_dasar.numeric' => 'Harga harus berupa angka',
                'harga_dasar.min' => 'Harga tidak boleh kurang dari 0',
            ]);

            $validated['nama_tindakan'] = ucwords(strtolower(trim($validated['nama_tindakan'])));
            $tindakan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data tindakan berhasil diperbarui',
                'treatment' => $tindakan
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete treatment data
     */
    public function destroy(MasterTindakan $tindakan)
    {
        try {
            $tindakan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data tindakan berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of treatment data
     */
    public function toggleActive(MasterTindakan $tindakan)
    {
        try {
            $tindakan->update(['is_active' => !$tindakan->is_active]);
            $statusText = $tindakan->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return response()->json([
                'success' => true,
                'message' => "Data tindakan berhasil {$statusText}",
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
