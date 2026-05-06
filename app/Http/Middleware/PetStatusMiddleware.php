<?php

namespace App\Http\Middleware;

use App\Models\Hewan;
use App\Models\RekamMedis;
use Closure;
use Illuminate\Http\Request;

class PetStatusMiddleware
{
    /**
     * Handle an incoming request rekam medis and invoice.
     * return redirect()->back() or intended
     */
    public function handle(Request $request, Closure $next)
    {
        $hewan = null;

        if ($request->filled('hewan_id')) {
            $hewan = Hewan::with('pemilik')->find($request->input('hewan_id'));
        } elseif ($request->filled('rekam_medis_id')) {
            $rekamMedis = RekamMedis::with('hewan.pemilik')->find($request->input('rekam_medis_id'));
            $hewan = $rekamMedis?->hewan;
        }

        if ($hewan && !$hewan->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Hewan tidak aktif, Mohon diaktifkan kembali oleh staff untuk dapat mengakses fitur ini'
            ], 403);
            // return redirect()->back()->with('alert-danger', 'Hewan tidak aktif, Mohon diaktifkan kembali oleh staff untuk dapat mengakses fitur ini');
        }

        return $next($request);
    }
}
