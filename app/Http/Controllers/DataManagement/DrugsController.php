<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\MasterObat;
use Illuminate\Http\Request;

class DrugsController extends Controller
{
    /**
     * Store newly created drug in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_obat' => 'required|string|max:255',
                'satuan' => 'required|string|max:100',
                'harga_satuan' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'tanggal_expired' => 'required|date',
            ], [
                'nama_obat.required' => 'Nama obat wajib diisi',
                'satuan.required' => 'Satuan wajib diisi',
                'harga_satuan.required' => 'Harga wajib diisi',
                'harga_satuan.numeric' => 'Harga harus berupa angka',
                'harga_satuan.min' => 'Harga tidak boleh kurang dari 0',
                'stok.required' => 'Stok wajib diisi',
                'stok.integer' => 'Stok harus berupa bilangan bulat',
                'stok.min' => 'Stok tidak boleh kurang dari 0',
                'tanggal_expired.required' => 'Tanggal kadaluarsa wajib diisi',
                'tanggal_expired.date' => 'Format tanggal tidak valid',
            ]);

            $validated['nama_obat'] = ucwords(strtolower(trim($validated['nama_obat'])));
            $validated['satuan'] = ucwords(strtolower(trim($validated['satuan'])));
            $drug = MasterObat::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data obat berhasil ditambahkan',
                'drug' => $drug,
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
     * Get all drugs data
     */
    public function getData()
    {
        try {
            return MasterObat::all();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update drug data
     */
    public function update(Request $request, MasterObat $obat)
    {
        try {
            $validated = $request->validate([
                'nama_obat' => 'required|string|max:255',
                'satuan' => 'required|string|max:100',
                'harga_satuan' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'tanggal_expired' => 'required|date',
            ], [
                'nama_obat.required' => 'Nama obat wajib diisi',
                'satuan.required' => 'Satuan wajib diisi',
                'harga_satuan.required' => 'Harga wajib diisi',
                'harga_satuan.numeric' => 'Harga harus berupa angka',
                'harga_satuan.min' => 'Harga tidak boleh kurang dari 0',
                'stok.required' => 'Stok wajib diisi',
                'stok.integer' => 'Stok harus berupa bilangan bulat',
                'stok.min' => 'Stok tidak boleh kurang dari 0',
                'tanggal_expired.required' => 'Tanggal kadaluarsa wajib diisi',
                'tanggal_expired.date' => 'Format tanggal tidak valid',
            ]);

            $validated['nama_obat'] = ucwords(strtolower(trim($validated['nama_obat'])));
            $validated['satuan'] = ucwords(strtolower(trim($validated['satuan'])));
            $obat->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data obat berhasil diperbarui',
                'drug' => $obat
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
     * Delete drug data
     */
    public function destroy(MasterObat $obat)
    {
        try {
            $obat->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data obat berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}
