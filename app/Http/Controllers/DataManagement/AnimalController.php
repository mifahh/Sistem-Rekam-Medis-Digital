<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\MasterJenisHewan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class AnimalController extends Controller
{
    /**
     * Store newly created animal in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'pemilik_id' => 'required|exists:pemilik,id',
                'nama_hewan' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
                'jenis_id' => 'required',
                'jenis_kelamin' => 'required|in:Jantan,Betina',
                'usia' => 'nullable|numeric|min:0',
                'ciri_fisik' => 'nullable|string|max:255',
                'nama_jenis_baru' => 'nullable|string|max:255|regex:/^[A-Za-z\s]+$/',
            ], [
                'pemilik_id.required' => 'Pemilik wajib dipilih',
                'pemilik_id.exists' => 'Pemilik tidak ditemukan',
                'nama_hewan.required' => 'Nama hewan wajib diisi',
                'jenis_id.required' => 'Jenis hewan wajib dipilih',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
                'jenis_kelamin.in' => 'Jenis kelamin tidak valid',
                'nama_hewan.regex' => 'Nama hewan hanya boleh berisi huruf dan spasi',
                'nama_jenis_baru.regex' => 'Nama jenis hewan baru hanya boleh berisi huruf dan spasi',
            ]);

            $jenis_id = $validated['jenis_id'];

            // Jika jenis adalah "lainnya", buat jenis baru terlebih dahulu
            if ($jenis_id === 'lainnya') {
                $jenis_id = $this->handleNewSpecies($validated);
            }

            // Buat data hewan
            $hewan = Hewan::create([
                'pemilik_id' => $validated['pemilik_id'],
                'jenis_id' => $jenis_id,
                'nama_hewan' => ucwords(strtolower(trim($validated['nama_hewan']))),
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'usia' => $validated['usia'],
                'ciri_fisik' => $validated['ciri_fisik'],
            ]);

            $hewan->load('pemilik', 'jenis');

            return response()->json([
                'success' => true,
                'message' => 'Data hewan berhasil didaftarkan',
                'hewan' => $hewan,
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
     * Get all animals data
     */
    public function getAllData()
    {
        try {
            return Hewan::with('pemilik', 'jenis')->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active animals data
     */
    public function getData()
    {
        try {
            return Hewan::with('pemilik', 'jenis')->where('is_active', true)->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get selected animal data
     */
    public function getById($id)
    {
        try {
            return Hewan::with('pemilik', 'jenis')->where('id', $id)->first();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get animals data filtered by rekam medis period (updated_at)
     */
    public function getDataByPeriod(Request $request)
    {
        try {
            $period = $request->query('period', 'all');
            $scope = $request->query('scope', 'active');

            $query = Hewan::with('pemilik', 'jenis');

            // Scope: active only or all
            if ($scope === 'active') {
                $query->where('is_active', true);
            }

            if ($period !== 'all') {
                $query->whereHas('rekamMedis', function ($q) use ($period) {
                    switch ($period) {
                        case 'today':
                            $q->whereDate('updated_at', Carbon::today());
                            break;
                        case 'yesterday':
                            $q->whereDate('updated_at', Carbon::yesterday());
                            break;
                        case 'this_week':
                            $q->whereBetween('updated_at', [
                                Carbon::now()->startOfWeek(),
                                Carbon::now()->endOfWeek(),
                            ]);
                            break;
                        case 'this_month':
                            $q->whereMonth('updated_at', Carbon::now()->month)
                              ->whereYear('updated_at', Carbon::now()->year);
                            break;
                    }
                });
            }

            return $query->get();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update animal data
     */
    public function update(Request $request, Hewan $hewan)
    {
        try {
            $validated = $request->validate([
                'pemilik_id' => 'required|exists:pemilik,id',
                'nama_hewan' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
                'jenis_id' => 'required',
                'jenis_kelamin' => 'required|in:Jantan,Betina',
                'usia' => 'nullable|numeric|min:0',
                'ciri_fisik' => 'nullable|string|max:255',
                'nama_jenis_baru' => 'nullable|string|max:255|regex:/^[A-Za-z\s]+$/',
            ], [
                'pemilik_id.required' => 'Pemilik wajib dipilih',
                'pemilik_id.exists' => 'Pemilik tidak ditemukan',
                'nama_hewan.required' => 'Nama hewan wajib diisi',
                'jenis_id.required' => 'Jenis hewan wajib dipilih',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
                'jenis_kelamin.in' => 'Jenis kelamin tidak valid',
                'nama_hewan.regex' => 'Nama hewan hanya boleh berisi huruf dan spasi',
                'nama_jenis_baru.regex' => 'Nama jenis hewan baru hanya boleh berisi huruf dan spasi',
            ]);

            $jenis_id = $validated['jenis_id'];

            // Jika jenis adalah "lainnya", buat jenis baru terlebih dahulu
            if ($jenis_id === 'lainnya') {
                $jenis_id = $this->handleNewSpecies($validated);
            }

            // Update data hewan
            $hewan->update([
                'pemilik_id' => $validated['pemilik_id'],
                'jenis_id' => $jenis_id,
                'nama_hewan' => ucwords(strtolower(trim($validated['nama_hewan']))),
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'usia' => $validated['usia'],
                'ciri_fisik' => $validated['ciri_fisik'],
            ]);

            $hewan->load('pemilik', 'jenis');

            return response()->json([
                'success' => true,
                'message' => 'Data hewan berhasil diperbarui',
                'hewan' => $hewan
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
     * Delete animal data
     */
    public function destroy(Hewan $hewan)
    {
        try {
            $hewan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data hewan berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of animal data
     */
    public function toggleActive(Hewan $hewan)
    {
        try {
            $hewan->update(['is_active' => !$hewan->is_active]);
            $statusText = $hewan->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return response()->json([
                'success' => true,
                'message' => "Data hewan berhasil {$statusText}",
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function handleNewSpecies($validated)
    {
        if (!$validated['nama_jenis_baru']) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'nama_jenis_baru' => ['Nama jenis hewan baru wajib diisi untuk pilihan "Lainnya"']
                ]
            ], 422);
        }
        $speciesName = ucwords(strtolower($validated['nama_jenis_baru']));
        $existingSpecies = MasterJenisHewan::where('nama_jenis', $speciesName)->first();
        if ($existingSpecies) {
            return $existingSpecies->id;
        } else {
            $newSpecies = MasterJenisHewan::create([
                'nama_jenis' => $speciesName
            ]);
            return $newSpecies->id;
        }
    }
}
