<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/Search/search');
    }

    /**
     * Perform an omni-search on Rekam Medis data.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        try {
            $records = \App\Models\RekamMedis::with([
                'hewan.pemilik',
                'hewan.jenis',
                'pemilik',
                'recordPemeriksaanFisik.pemeriksaanFisik',
                'recordDiagnosa.diagnosa',
                'recordTindakan.tindakan',
                'recordResep.obat',
            ])
            ->where(function ($q) use ($query) {
                // Search by nomor_ambulator directly on RekamMedis
                $q->where('nomor_ambulator', 'LIKE', "%{$query}%")
                  // Search by tanggal_waktu
                  ->orWhere('tanggal_waktu', 'LIKE', "%{$query}%")
                  // Search by nama_dokter_hewan
                  ->orWhere('nama_dokter_hewan', 'LIKE', "%{$query}%")
                  // Search through relationships
                  ->orWhereHas('hewan', function ($subQ) use ($query) {
                      $subQ->where('nama_hewan', 'LIKE', "%{$query}%")
                           ->orWhereHas('jenis', function ($subSubQ) use ($query) {
                               $subSubQ->where('nama_jenis', 'LIKE', "%{$query}%");
                           });
                  })
                  ->orWhereHas('pemilik', function ($subQ) use ($query) {
                      $subQ->where('nama_lengkap', 'LIKE', "%{$query}%");
                  });
            })
            ->orderBy('tanggal_waktu', 'desc')
            ->limit(50)
            ->get();

            return response()->json([
                'success' => true,
                'data' => $records
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan pencarian: ' . $e->getMessage()
            ], 500);
        }
    }
}
