<?php

namespace App\Http\Controllers\DataManagement;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\MasterJenisHewan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class AnimalController extends Controller
{
    public function create(Request $request)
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
                if (!$validated['nama_jenis_baru']) {
                    return response()->json([
                        'success' => false,
                        'errors' => [
                            'nama_jenis_baru' => 'Nama jenis hewan baru wajib diisi untuk pilihan "Lainnya"'
                        ]
                    ], 422);
                }

                $existingSpecies = MasterJenisHewan::where('nama_jenis', $validated['nama_jenis_baru'])->first();

                if ($existingSpecies) {
                    $jenis_id = $existingSpecies->id;
                } else {
                    $newSpecies = MasterJenisHewan::create([
                        'nama_jenis' => $validated['nama_jenis_baru']
                    ]);
                    $jenis_id = $newSpecies->id;
                }
            }

            // Buat data hewan
            $hewan = Hewan::create([
                'pemilik_id' => $validated['pemilik_id'],
                'jenis_id' => $jenis_id,
                'nama_hewan' => $validated['nama_hewan'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'usia' => $validated['usia'],
                'ciri_fisik' => $validated['ciri_fisik'],
            ]);

            $speciesName = MasterJenisHewan::find($jenis_id)?->nama_jenis ?? 'Lainnya';

            return response()->json([
                'success' => true,
                'message' => 'Data hewan berhasil didaftarkan',
                'hewan_id' => $hewan->id,
                'species_name' => $speciesName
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

    public function getData()
    {
        return Hewan::with('jenis')->get();
    }

    public function update(Request $request): RedirectResponse
    {

        return back();
    }

    public function destroy(Request $request): RedirectResponse
    {

        return redirect('/');
    }

}
