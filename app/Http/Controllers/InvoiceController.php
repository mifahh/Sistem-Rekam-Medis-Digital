<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MasterObat;
use App\Models\MasterTindakan;
use App\Models\Pemilik;
use Carbon\Carbon;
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
            $invoices = Invoice::with(['rekamMedis', 'items', 'pemilik', 'hewan'])->get();

            return response()->json([
                'success' => true,
                'invoices' => $invoices->map(fn($inv) => [
                    'id' => $inv->id,
                    'invoiceNumber' => $inv->invoice_number,
                    'ownerName' => $inv->nama_penerima,
                    'petName' => $inv->hewan?->nama_hewan ?? '-',
                    'totalAmount' => $inv->jumlah_total ?? 0,
                    'status' => $inv->status,
                ]),
            ]);
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
    * Show the form for creating a new invoice.
    */
    public function create(): Response
    {
        return Inertia::render('Dashboard/Staff/Invoices/buat-invoice');
    }

    /**
    * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'hewan_id' => 'nullable|exists:hewan,id',
                'nama_penerima' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
                'nomor_telepon' => 'required|string|max:20|regex:/^08[0-9]{8,11}$/',
                'alamat' => 'required|string',
                'harga_jasa_dokter' => 'nullable|numeric|min:0',
                'jumlah_total' => 'required|numeric|min:0',
                'items' => 'required|array',
                'items.tindakan' => 'array',
                'items.resep' => 'array',
                'items.penitipan' => 'array',
                'items.rawatInap' => 'array',
                'items.lainnya' => 'array',
            ]);

            $invoice = Invoice::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'hewan_id' => $validated['hewan_id'],
                'nama_penerima' => $validated['nama_penerima'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'alamat' => $validated['alamat'],
                'harga_jasa_dokter' => $validated['harga_jasa_dokter'] ?? 0,
                'jumlah_total' => $validated['jumlah_total'],
                'status' => 'Belum Bayar',
                'tanggal_pembayaran' => now()->toDateString(),
            ]);

            // Add Tindakan items
            if (!empty($validated['items']['tindakan'])) {
                foreach ($validated['items']['tindakan'] as $tindakan) {
                    $tindakanData = MasterTindakan::find($tindakan['tindakan_id']);
                    if ($tindakanData) {
                        $price = $tindakanData->harga_dasar ?? 0;
                        InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'item_name' => 'tindakan_' . $tindakanData->nama_tindakan,
                            'price_at_that_time' => $price,
                            'qty' => $tindakan['jumlah'] ?? 1,
                            'subtotal' => $price * ($tindakan['jumlah'] ?? 1),
                        ]);
                    }
                }
            }

            // Add Resep items
            if (!empty($validated['items']['resep'])) {
                foreach ($validated['items']['resep'] as $resep) {
                    $obat = MasterObat::find($resep['obat_id']);
                    if ($obat) {
                        $price = $obat->harga_satuan ?? 0;
                        InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'item_name' => 'resep_' . $obat->nama_obat . ' (' . $obat->satuan . ')',
                            'price_at_that_time' => $price,
                            'qty' => $resep['jumlah'] ?? 1,
                            'subtotal' => $price * ($resep['jumlah'] ?? 1),
                        ]);
                    }
                }
            }

            // Add Penitipan items
            if (!empty($validated['items']['penitipan'])) {
                foreach ($validated['items']['penitipan'] as $penitipan) {
                    if (!empty($penitipan['tanggal_mulai']) && !empty($penitipan['tanggal_selesai'])) {
                        $startDate = Carbon::parse($penitipan['tanggal_mulai']);
                        $endDate = Carbon::parse($penitipan['tanggal_selesai']);
                        $days = $penitipan['jumlah_hari'] ?? $endDate->diffInDays($startDate) + 1;
                        $subtotal = ($penitipan['harga_per_hari'] ?? 0) * max(1, $days);

                        InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'item_name' => 'penitipan_',
                            'price_at_that_time' => $penitipan['harga_per_hari'] ?? 0,
                            'qty' => max(1, $days),
                            'subtotal' => $subtotal,
                            'item_start_date' => $penitipan['tanggal_mulai'],
                            'item_end_date' => $penitipan['tanggal_selesai'],
                        ]);
                    }
                }
            }

            // Add Rawat Inap / Intensif items
            if (!empty($validated['items']['rawatInap'])) {
                foreach ($validated['items']['rawatInap'] as $rawat) {
                    if (!empty($rawat['tanggal_mulai']) && !empty($rawat['tanggal_selesai'])) {
                        $startDate = Carbon::parse($rawat['tanggal_mulai']);
                        $endDate = Carbon::parse($rawat['tanggal_selesai']);
                        $days = $rawat['jumlah_hari'] ?? $endDate->diffInDays($startDate) + 1;
                        $subtotal = ($rawat['harga_per_hari'] ?? 0) * max(1, $days);

                        InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'item_name' => 'rawat_' . ($rawat['tipe'] ?? 'Rawat Inap'),
                            'price_at_that_time' => $rawat['harga_per_hari'] ?? 0,
                            'qty' => max(1, $days),
                            'subtotal' => $subtotal,
                            'item_start_date' => $rawat['tanggal_mulai'],
                            'item_end_date' => $rawat['tanggal_selesai'],
                        ]);
                    }
                }
            }

            // Add Lain-lain items
            if (!empty($validated['items']['lainnya'])) {
                foreach ($validated['items']['lainnya'] as $lainnya) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_name' => 'lain_' . ($lainnya['nama'] ?? 'Lain-lain'),
                        'price_at_that_time' => $lainnya['subtotal'] ?? 0,
                        'qty' => 1,
                        'subtotal' => $lainnya['subtotal'] ?? 0,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Invoice berhasil dibuat',
                'invoice' => $invoice,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Validasi gagal',
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat invoice: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified invoice.
     */
    public function show($id): Response
    {
        try {
            $invoice = Invoice::with(['items', 'pemilik', 'hewan'])->findOrFail($id);

            return Inertia::render('Dashboard/Staff/Invoices/detail-pembayaran', [
                'invoice' => $invoice,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice tidak ditemukan',
            ], 404);
        }
    }

    /**
     * Print the specified invoice.
     */
    public function print($id): Response
    {
        try {
            $invoice = Invoice::with(['items', 'pemilik', 'hewan'])->findOrFail($id);

            return Inertia::render('Dashboard/Print/PrintDetailPembayaran', [
                'invoice' => $invoice,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice tidak ditemukan',
            ], 404);
        }
    }

    /**
     * Confirm payment for an invoice.
     */
    public function confirmPayment(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'metode_pembayaran' => 'required|in:Tunai,Transfer,EDC,QRIS',
                'tanggal_pembayaran' => 'required|date',
            ]);

            $invoice = Invoice::findOrFail($id);

            $invoice->update([
                'status' => 'Sudah Bayar',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dikonfirmasi',
                'invoice' => $invoice,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Validasi gagal',
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengkonfirmasi pembayaran: ' . $e->getMessage(),
            ], 500);
        }
    }
    private function generateInvoiceNumber(): int
    {
        $today = date('Ymd');

        $lastInvoice = Invoice::where('invoice_number', 'like', $today . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return (int) ($today . str_pad($nextNumber, 3, '0', STR_PAD_LEFT));
    }
}
