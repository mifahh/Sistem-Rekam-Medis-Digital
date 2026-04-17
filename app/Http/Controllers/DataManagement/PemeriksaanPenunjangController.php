<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\MasterPemeriksaanPenunjang;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PemeriksaanPenunjangController extends Controller
{
    /**
     * Display the pemeriksaan penunjang page.
     */
    public function index()
    {
        return Inertia::render('Dashboard/Staff/Management/data-pemeriksaan-penunjang');
    }

    /**
     * Get all pemeriksaan penunjang data
     */
    public function getAllData()
    {
        try {
            return MasterPemeriksaanPenunjang::all();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active pemeriksaan penunjang data
     */
    public function getData()
    {
        try {
            return MasterPemeriksaanPenunjang::where('is_active', true)->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store newly created pemeriksaan penunjang in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_pemeriksaan_penunjang' => 'required|string|max:255',
                'harga_dasar' => 'required|numeric|min:0',
                'deskripsi' => 'nullable|string|max:500',
            ], [
                'nama_pemeriksaan_penunjang.required' => 'Nama pemeriksaan penunjang wajib diisi',
                'harga_dasar.required' => 'Harga wajib diisi',
                'harga_dasar.numeric' => 'Harga harus berupa angka',
                'harga_dasar.min' => 'Harga tidak boleh kurang dari 0',
            ]);

            $validated['nama_pemeriksaan_penunjang'] = ucwords(strtolower(trim($validated['nama_pemeriksaan_penunjang'])));
            $item = MasterPemeriksaanPenunjang::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data pemeriksaan penunjang berhasil ditambahkan',
                'pemeriksaan_penunjang' => $item,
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
     * Update pemeriksaan penunjang data
     */
    public function update(Request $request, MasterPemeriksaanPenunjang $pemeriksaanPenunjang)
    {
        try {
            $validated = $request->validate([
                'nama_pemeriksaan_penunjang' => 'required|string|max:255',
                'harga_dasar' => 'required|numeric|min:0',
                'deskripsi' => 'nullable|string|max:500',
            ], [
                'nama_pemeriksaan_penunjang.required' => 'Nama pemeriksaan penunjang wajib diisi',
                'harga_dasar.required' => 'Harga wajib diisi',
                'harga_dasar.numeric' => 'Harga harus berupa angka',
                'harga_dasar.min' => 'Harga tidak boleh kurang dari 0',
            ]);

            $validated['nama_pemeriksaan_penunjang'] = ucwords(strtolower(trim($validated['nama_pemeriksaan_penunjang'])));
            $pemeriksaanPenunjang->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data pemeriksaan penunjang berhasil diperbarui',
                'item' => $pemeriksaanPenunjang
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
     * Toggle active status of pemeriksaan penunjang
     */
    public function toggleActive(MasterPemeriksaanPenunjang $pemeriksaanPenunjang)
    {
        try {
            $pemeriksaanPenunjang->update(['is_active' => !$pemeriksaanPenunjang->is_active]);
            $statusText = $pemeriksaanPenunjang->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return response()->json([
                'success' => true,
                'message' => "Data pemeriksaan penunjang berhasil {$statusText}",
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
