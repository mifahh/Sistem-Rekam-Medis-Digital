<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Hewan;
use App\Models\Invoice;
use App\Models\MasterJenisHewan;
use App\Models\RekamMedis;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(Request $request)
    {
        // Super admin only has kelola-akun, no dashboard
        if ($request->user()->role === 'super_admin') {
            return redirect()->intended(route('kelola-akun', absolute: false));
        }

        $totalPets = Hewan::count();
        $totalDoctorPets = Hewan::whereHas('rekamMedis', function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                })->count();
        $speciesCounts = Hewan::select('jenis_id', DB::raw('count(*) as total'))
            ->groupBy('jenis_id')
            ->pluck('total', 'jenis_id');

        $speciesStats = MasterJenisHewan::get()->map(function ($jenis) use ($speciesCounts, $totalPets) {
            $count = $speciesCounts->get($jenis->id, 0);
            return [
                'id' => $jenis->id,
                'nama_jenis' => $jenis->nama_jenis,
                'count' => $count,
                'percent' => $totalPets > 0 ? round($count / $totalPets * 100, 1) : 0,
            ];
        });

        // Recent invoices
        $recentInvoices = Invoice::with('hewan', 'pemilik')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get()
            ->map(function ($invoice) {
                return [
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'recipient_name' => $invoice->nama_penerima,
                    'pet_name' => $invoice->hewan?->nama_hewan ?? ' ',
                    'amount' => $invoice->jumlah_total,
                    'tanggal_pembayaran' => $invoice->tanggal_pembayaran ? Carbon::parse($invoice->tanggal_pembayaran)->format('d M Y') : null,
                    'status' => $invoice->status,
                ];
            });

        return Inertia::render('Dashboard/index', [
            'stats' => [
                'totalDoctorPets' => $totalDoctorPets,
                'totalDoctorActivePets' => Hewan::whereHas('rekamMedis', function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                })->where('is_active', true)->count(),
                'pendingPets' => Hewan::whereHas('rekamMedis', function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id)
                            ->where('status', 'draft');
                })->count(),
                'pendingActivePets' => Hewan::whereHas('rekamMedis', function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id)
                            ->where('status', 'draft');
                })->where('is_active', true)->count(),
                'totalDoctorDraftMedicalRecords' => RekamMedis::where('user_id', $request->user()->id)->where('status', 'draft')->count(),
                'totalDoctorFinalMedicalRecords' => RekamMedis::where('user_id', $request->user()->id)->where('status', 'final')->count(),
                'totalDoctorMedicalRecords' => RekamMedis::where('user_id', $request->user()->id)->count(),

                'activePets' => Hewan::where('is_active', true)->count(),
                'totalPets' => $totalPets,
                'draftMedicalRecords' => RekamMedis::where('status', 'draft')->count(),
                'activeMedicalRecords' => RekamMedis::count(),
                'totalRevenue' => Invoice::where('status', 'Sudah Bayar')->sum('jumlah_total'),
                'pendingInvoices' => Invoice::where('status', 'Belum Bayar')->count(),
                'pendingAmount' => Invoice::where('status', 'Belum Bayar')->sum('jumlah_total'),
                'invoicesToday' => Invoice::whereDate('created_at', Carbon::today())->count(),
                'invoicesTodayAmount' => Invoice::whereDate('created_at', Carbon::today())->sum('jumlah_total'),
                'invoicesThisWeek' => Invoice::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count(),
                'invoicesThisWeekAmount' => Invoice::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->sum('jumlah_total'),
                'invoicesThisMonth' => Invoice::whereBetween('created_at', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth()
                ])->count(),
                'invoicesThisMonthAmount' => Invoice::whereBetween('created_at', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth()
                ])->sum('jumlah_total'),
                'recentInvoices' => $recentInvoices,
                'speciesStats' => $speciesStats,
            ],
        ]);
    }

    public function switchRole(Request $request, string $role): RedirectResponse
    {
        // Validate role
        if (!in_array($role, ['staff', 'dokter'])) {
            return Redirect::route('dashboard');
        }

        // Update user role in database
        $request->user()->update(['role' => $role]);

        // Update session
        $request->session()->put('role', $role);

        return Redirect::route('dashboard');
    }
}
