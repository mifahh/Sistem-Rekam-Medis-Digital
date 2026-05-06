<?php

namespace App\Http\Middleware;

use App\Models\Hewan;
use App\Models\Pemilik;
use App\Models\RekamMedis;
use Closure;
use Illuminate\Http\Request;

class OwnerStatusMiddleware
{
    /**
     * Handle an incoming request rekam medis and invoice.
     * return redirect()->back() or intended
     */
    public function handle(Request $request, Closure $next)
    {
        $pemilik = null;

        if ($request->filled('pemilik_id')) {
            $pemilik = Pemilik::find($request->input('pemilik_id'));
        } elseif ($request->filled('hewan_id')) {
            $hewan = Hewan::with('pemilik')->find($request->input('hewan_id'));
            $pemilik = $hewan?->pemilik;
        } elseif ($request->filled('rekam_medis_id')) {
            $rekamMedis = RekamMedis::with('hewan.pemilik')->find($request->input('rekam_medis_id'));
            $pemilik = $rekamMedis?->hewan?->pemilik;
        }

        if ($pemilik && !$pemilik->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Pemilik hewan tidak aktif, Mohon diaktifkan kembali oleh staff untuk dapat mengakses fitur ini'
            ], 403);
            // return redirect()->back()->with('alert-danger', 'Pemilik hewan tidak aktif, Mohon diaktifkan kembali oleh staff untuk dapat mengakses fitur ini');
        }

        return $next($request);
    }
}
