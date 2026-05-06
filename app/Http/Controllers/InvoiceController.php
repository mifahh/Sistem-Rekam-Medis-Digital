<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Invoice;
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

    /**
     * load all invoice data
     */
    public function getAllData(){
        try{
            // load data here
            return Invoice::with(['rekamMedis', 'items', 'pemilik', 'hewan'])->get();
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
    * Store a newly created resource in storage.
    */

}
