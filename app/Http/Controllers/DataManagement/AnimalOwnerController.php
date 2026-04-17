<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\Pemilik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class AnimalOwnerController extends Controller
{
    /**
     * Store newly created owner in storage.
     */
    public function store(Request $request)
    {
        try {
            $messages = [
                'required' => ':attribute wajib diisi',
                'max' => ':attribute tidak boleh lebih dari :max karakter',
                'unique' => ':attribute sudah terdaftar dalam sistem',
                'string' => ':attribute harus berupa teks',
                'regex' => ':attribute tidak valid',
            ];

            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
                'nomor_telepon' => 'required|string|max:20|unique:pemilik,nomor_telepon|regex:/^08[0-9]{8,11}$/',
                'alamat' => 'required|string|max:255',
            ], $messages);

            $validated['nama_lengkap'] = ucwords(strtolower(trim($validated['nama_lengkap'])));
            $owner = Pemilik::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data pemilik berhasil ditambahkan',
                'owner' => $owner,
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
     * Get all owners data
     */
    public function getAllData()
    {
        try {
            return Pemilik::all();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active owners data
     */
    public function getData()
    {
        try {
            return Pemilik::where('is_active', true)->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update owner data
     */
    public function update(Request $request, Pemilik $pemilik)
    {
        try {
            $messages = [
                'required' => ':attribute wajib diisi',
                'max' => ':attribute tidak boleh lebih dari :max karakter',
                'unique' => ':attribute sudah terdaftar dalam sistem',
                'string' => ':attribute harus berupa teks',
                'regex' => ':attribute tidak valid',
            ];

            $validated = $request->validate([
                'nama_lengkap' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
                'nomor_telepon' => 'required|string|max:20|unique:pemilik,nomor_telepon,' . $pemilik->id . '|regex:/^08[0-9]{8,11}$/',
                'alamat' => 'required|string|max:255',
            ], $messages);

            $validated['nama_lengkap'] = ucwords(strtolower(trim($validated['nama_lengkap'])));
            $pemilik->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data pemilik berhasil diperbarui',
                'owner' => $pemilik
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
     * Delete owner data
     */
    public function destroy(Pemilik $pemilik)
    {
        try {
            $pemilik->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data pemilik berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of owner data
     */
    public function toggleActive(Pemilik $pemilik)
    {
        try {
            $pemilik->update(['is_active' => !$pemilik->is_active]);
            $statusText = $pemilik->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return response()->json([
                'success' => true,
                'message' => "Data pemilik berhasil {$statusText}",
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
