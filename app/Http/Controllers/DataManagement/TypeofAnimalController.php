<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\MasterJenisHewan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TypeofAnimalController extends Controller
{
    /**
     * Display the jenis hewan management page.
     */
    public function index()
    {
        return Inertia::render('Dashboard/Staff/Management/data-jenis-hewan');
    }

    /**
     * Get all jenis hewan data.
     */
    public function getAllData()
    {
        try {
            return MasterJenisHewan::all();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active jenis hewan data.
     */
    public function getData()
    {
        try {
            return MasterJenisHewan::where('is_active', true)->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store newly created jenis hewan in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_jenis' => 'required|string|max:255',
            ], [
                'nama_jenis.required' => 'Nama jenis hewan wajib diisi',
            ]);

            $validated['nama_jenis'] = ucwords(strtolower(trim($validated['nama_jenis'])));
            $item = MasterJenisHewan::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data jenis hewan berhasil ditambahkan',
                'jenis_hewan' => $item,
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
     * Update jenis hewan data.
     */
    public function update(Request $request, MasterJenisHewan $jenisHewan)
    {
        try {
            $validated = $request->validate([
                'nama_jenis' => 'required|string|max:255',
            ], [
                'nama_jenis.required' => 'Nama jenis hewan wajib diisi',
            ]);

            $validated['nama_jenis'] = ucwords(strtolower(trim($validated['nama_jenis'])));
            $jenisHewan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data jenis hewan berhasil diperbarui',
                'item' => $jenisHewan,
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
     * Toggle active status of jenis hewan.
     */
    public function toggleActive(MasterJenisHewan $jenisHewan)
    {
        try {
            $jenisHewan->update(['is_active' => !$jenisHewan->is_active]);
            $statusText = $jenisHewan->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return response()->json([
                'success' => true,
                'message' => "Data jenis hewan berhasil {$statusText}",
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
