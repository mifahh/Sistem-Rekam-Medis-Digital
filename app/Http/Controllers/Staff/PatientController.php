<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Pemilik;
use App\Models\Hewan;
use App\Models\MasterJenisHewan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class PatientController extends Controller
{
        public function create()
        {
            return Inertia::render('Dashboard/Staff/registrasi', [
                'owners' => Pemilik::all(),
                'animalTypes' => MasterJenisHewan::all()
            ]);
        }

        public function store(Request $request)
        {
            // Logic to store patient registration data
        }

        public function index(Request $request)
        {
            // Logic to display list of registered patients
            return Inertia::render('Dashboard/Staff/Management/data-pemilik-pasien', [
                'owners' => Pemilik::all(),
                'animals' => Hewan::with('jenis')->get()
            ]);
        }
}
