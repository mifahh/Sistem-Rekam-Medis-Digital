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
        $selected_status = $request->input('status');
        $selected_sortBy = $request->input('sortBy');
        $selected_sort = $request->input('sort');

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
                'dokter',
                'recordPemeriksaanFisik.pemeriksaanFisik',
                'recordDiagnosa.diagnosa',
                'recordTindakan.tindakan',
                'recordResep.obat',
            ])
            ->leftJoin('hewan', 'rekam_medis.hewan_id', '=', 'hewan.id')
            ->leftJoin('users', 'rekam_medis.user_id', '=', 'users.id')
            ->leftjoin('pemilik', 'hewan.pemilik_id', '=', 'pemilik.id')
            ->select('rekam_medis.*')
            ->where(function ($q) use ($query) {
                // Search by nomor_ambulator directly on RekamMedis
                $q->where('rekam_medis.nomor_ambulator', 'LIKE', "%{$query}%")
                  // Search by tanggal
                  ->orWhere('rekam_medis.tanggal', 'LIKE', "%{$query}%")
                  // Search by nama_dokter_hewan
                  ->orWhere('users.nama_lengkap', 'LIKE', "%{$query}%")
                  // Search through relationships
                  ->orWhere('hewan.nama_hewan', 'LIKE', "%{$query}%")
                  ->orWhere('pemilik.nama_lengkap', 'LIKE', "%{$query}%")
                  ->orWhere('pemilik.alamat', 'LIKE', "%{$query}%")
                  ->orWhere('pemilik.nomor_telepon', 'LIKE', "%{$query}%")
                  ->orWhereHas('hewan.jenis', function ($subSubQ) use ($query) {
                        $subSubQ->where('nama_jenis', 'LIKE', "%{$query}%");
                  });
            })
            ->when($selected_status, function ($q) use ($selected_status) {
                return $q->where('rekam_medis.status', $selected_status);
            });

            // Handle sorting
            $sortDirection = in_array(strtolower($selected_sort), ['asc', 'desc']) ? strtolower($selected_sort) : 'desc';

            if ($selected_sortBy === 'nama_hewan') {
                $records->orderBy('hewan.nama_hewan', $sortDirection);
            } elseif ($selected_sortBy === 'nama_pemilik') {
                $records->orderBy('pemilik.nama_lengkap', $sortDirection);
            } else {
                $records->orderBy('rekam_medis.tanggal', $sortDirection)
                        ->orderBy('rekam_medis.id', 'desc'); // fallback tie-breaker
            }

            $paginated = $records->paginate(5);

            return response()->json([
                'success' => true,
                'data' => $paginated->items(),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'has_more' => $paginated->hasMorePages(),
                    'total' => $paginated->total(),
                    'from' => $paginated->firstItem(),
                    'to' => $paginated->lastItem(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan pencarian: ' . $e->getMessage()
            ], 500);
        }
    }
}
