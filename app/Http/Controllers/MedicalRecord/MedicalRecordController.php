<?php

namespace App\Http\Controllers\MedicalRecord;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class MedicalRecordController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/Dokter/kelola-rekam-medis');
    }

    /**
     * Show the form for creating a new medical record.
     */
    public function create(): Response
    {
        return Inertia::render('Dashboard/Dokter/buat-rekam-medis');
    }
}
