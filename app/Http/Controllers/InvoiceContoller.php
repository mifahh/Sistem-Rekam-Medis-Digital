<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class InvoiceController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/Staff/Invoices/data-pembayaran');
    }

}
