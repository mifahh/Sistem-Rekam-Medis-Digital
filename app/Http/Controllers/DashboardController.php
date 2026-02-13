<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/index');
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
