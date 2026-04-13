<?php

namespace App\Http\Controllers\MedicalRecord;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use App\Models\RecordPemeriksaanFisik;
use App\Models\RecordDiagnosa;
use App\Models\RecordTindakan;
use App\Models\RecordResep;
use App\Models\MasterPemeriksaanFisik;
use App\Models\MasterDiagnosa;
use App\Models\MasterTindakan;
use App\Models\MasterObat;
use App\Models\Hewan;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class MedicalRecordController extends Controller
{
    /**
     * Display the kelola rekam medis view.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/Dokter/kelola-rekam-medis');
    }

    /**
     * Show the form for creating a new medical record.
     * Passes all master data needed for the wizard.
     */
    public function create(): Response
    {
        return Inertia::render('Dashboard/Dokter/buat-rekam-medis');
    }

    /**
     * Get draft rekam medis for current dokter.
     */
    public function getDraft()
    {
        try {
            $user = Auth::user();

            $draft = RekamMedis::where('nama_dokter_hewan', $user->nama_lengkap)
                ->where('status', 'draft')
                ->where('is_locked', false)
                ->where('current_step', '<', 6)
                ->with([
                    'hewan.pemilik',
                    'hewan.jenis',
                    'pemilik',
                    'recordPemeriksaanFisik.pemeriksaanFisik',
                    'recordDiagnosa.diagnosa',
                    'recordTindakan.tindakan',
                    'recordResep.obat',
                ])
                ->first();

            return response()->json([
                'success' => true,
                'draft' => $draft,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil draft: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get rekam medis data by hewan_id.
     */
    public function getRecordsByHewan($id)
    {
        try {
            $records = RekamMedis::where('hewan_id', $id)
                ->with([
                    'hewan',
                    'pemilik',
                    'recordPemeriksaanFisik.pemeriksaanFisik',
                    'recordDiagnosa.diagnosa',
                    'recordTindakan.tindakan',
                    'recordResep.obat',
                ])
                ->orderBy('tanggal', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $records
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data rekam medis: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a draft rekam medis.
     */
    public function deleteDraft($id)
    {
        try {
            $rekamMedis = RekamMedis::where('id', $id)
                ->where('status', 'draft')
                ->where('is_locked', false)
                ->firstOrFail();

            // Delete sub-records
            $rekamMedis->recordPemeriksaanFisik()->forceDelete();
            $rekamMedis->recordDiagnosa()->forceDelete();
            $rekamMedis->recordTindakan()->forceDelete();
            $rekamMedis->recordResep()->forceDelete();
            $rekamMedis->delete();

            return response()->json([
                'success' => true,
                'message' => 'Draft berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus draft: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store/update a specific wizard step.
     * Uses a single storeStep method dispatching by step number.
     */
    public function storeStep(Request $request, $step)
    {
        try {
            $method = 'handleStep' . $step;
            if (!method_exists($this, $method)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Step tidak valid',
                ], 400);
            }

            return DB::transaction(function () use ($request, $step, $method) {
                return $this->$method($request);
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Step 1: Pemeriksaan Umum — createOrUpdate rekam_medis
     */
    private function handleStep1(Request $request)
    {
        $message = [
            'required' => ':attribute wajib diisi',
            'exists' => ':attribute tidak ditemukan',
            'string' => ':attribute harus berupa string',
            'date' => ':attribute harus berupa tanggal',
            'numeric' => ':attribute harus berupa angka',
            'max' => ':attribute maksimal :max karakter',
            'min' => ':attribute minimal :min',
        ];

        $validated = $request->validate([
            'rekam_medis_id' => 'nullable|exists:rekam_medis,id',
            'hewan_id' => 'required|exists:hewan,id',
            'usia' => 'nullable|numeric|min:0',
            'ciri_fisik' => 'nullable|string|max:255',
            'nama_dokter_hewan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tujuan' => 'nullable|string|max:255',
            'anamnesis' => 'required|string',
            'suhu' => 'required|numeric|min:0|max:100',
            'berat_badan' => 'required|numeric|min:0',
        ], $message);

        // Get hewan to find pemilik_id
        $hewan = Hewan::findOrFail($validated['hewan_id']);

        $data = [
            'pemilik_id' => $hewan->pemilik_id,
            'hewan_id' => $validated['hewan_id'],
            'usia' => $validated['usia'] ?? $hewan->usia ?? null,
            'ciri_fisik' => $validated['ciri_fisik'] ?? $hewan->ciri_fisik ?? null,
            'nama_dokter_hewan' => $validated['nama_dokter_hewan'],
            'tanggal' => $validated['tanggal'],
            'tujuan' => $validated['tujuan'] ?? null,
            'anamnesis' => $validated['anamnesis'],
            'suhu' => $validated['suhu'],
            'berat_badan' => $validated['berat_badan'],
            'status' => 'draft',
            'current_step' => 2,
        ];

        if ($validated['rekam_medis_id']) {
            // auto update data hewan terdaftar
            if($validated['usia'] != $hewan->usia || $validated['ciri_fisik'] != $hewan->ciri_fisik){
                $hewan->update([
                    'usia' => $validated['usia'],
                    'ciri_fisik' => $validated['ciri_fisik'],
                ]);
            }
            $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
                ->where('is_locked', false)
                ->firstOrFail();
            $rekamMedis->update($data);
        } else {
            $data['nomor_ambulator'] = $this->generateNomorAmbulator();
            $rekamMedis = RekamMedis::create($data);
        }

        $rekamMedis->load('hewan.pemilik', 'hewan.jenis', 'pemilik');

        return response()->json([
            'success' => true,
            'message' => 'Data pemeriksaan umum berhasil disimpan',
            'rekam_medis' => $rekamMedis,
        ]);
    }

    /**
     * Step 2: Pemeriksaan Fisik — sync record_pemeriksaan_fisik
     */
    private function handleStep2(Request $request)
    {
        //karena object array maka pesan error tidak bisa menggunakan :attribute
        $message = [
            'required' => 'wajib ada',
            'exists' => ':attribute tidak ditemukan',
            'string' => 'harus berupa string',
            'max' => 'maksimal :max karakter',
            'array' => ':attribute harus berupa array',
            'in' => 'harus berupa Normal atau Abnormal',
        ];

        $validated = $request->validate([
            'rekam_medis_id' => 'required|exists:rekam_medis,id',
            'pemeriksaan_fisik' => 'nullable|array',
            'pemeriksaan_fisik.*.pemeriksaan_fisik_id' => 'required|exists:master_pemeriksaan_fisik,id',
            'pemeriksaan_fisik.*.hasil' => 'required|in:Normal,Abnormal',
            'pemeriksaan_fisik.*.keterangan' => 'nullable|string|max:255',
        ], $message);

        $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
            ->where('is_locked', false)
            ->firstOrFail();

        // Soft-delete existing records, then re-create
        $rekamMedis->recordPemeriksaanFisik()->forceDelete();

        $items = $validated['pemeriksaan_fisik'] ?? [];
        foreach ($items as $item) {
            RecordPemeriksaanFisik::create([
                'rekam_medis_id' => $rekamMedis->id,
                'pemeriksaan_fisik_id' => $item['pemeriksaan_fisik_id'],
                'hasil' => $item['hasil'],
                'keterangan' => $item['keterangan'] ?? null,
            ]);
        }

        $rekamMedis->update(['current_step' => 3]);

        return response()->json([
            'success' => true,
            'message' => 'Data pemeriksaan fisik berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Step 3: Diagnosa — sync record_diagnosa
     */
    private function handleStep3(Request $request)
    {
        $message = [
            'required' => ':attribute wajib ada',
            'exists' => ':attribute tidak ditemukan',
            'string' => 'harus berupa string',
            'max' => 'maksimal :max karakter',
            'array' => ':attribute harus berupa array',
        ];

        $validated = $request->validate([
            'rekam_medis_id' => 'required|exists:rekam_medis,id',
            'diagnosa' => 'nullable|array',
            'diagnosa.*.diagnosa_id' => 'required|exists:master_diagnosa,id',
            'diagnosa.*.keterangan' => 'nullable|string|max:255',
        ], $message);

        $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
            ->where('is_locked', false)
            ->firstOrFail();

        // Delete existing and re-create
        $rekamMedis->recordDiagnosa()->forceDelete();

        $items = $validated['diagnosa'] ?? [];
        foreach ($items as $item) {
            RecordDiagnosa::create([
                'rekam_medis_id' => $rekamMedis->id,
                'diagnosa_id' => $item['diagnosa_id'],
                'keterangan' => $item['keterangan'] ?? null,
            ]);
        }

        $rekamMedis->update(['current_step' => 4]);

        return response()->json([
            'success' => true,
            'message' => 'Data diagnosa berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Step 4: Terapi/Tindakan — sync record_tindakan
     */
    private function handleStep4(Request $request)
    {
        $message = [
            'required' => 'wajib ada',
            'exists' => ':attribute tidak ditemukan',
            'array' => ':attribute harus berupa array',
            'numeric' => 'harus berupa angka',
            'integer' => 'harus berupa bilangan bulat',
            'min' => 'minimal :min',
        ];

        $validated = $request->validate([
            'rekam_medis_id' => 'required|exists:rekam_medis,id',
            'tindakan' => 'nullable|array',
            'tindakan.*.tindakan_id' => 'required|exists:master_tindakan,id',
            'tindakan.*.harga_saat_ini' => 'required|numeric|min:0',
            'tindakan.*.jumlah' => 'required|integer|min:1',
            'tindakan.*.subtotal' => 'required|numeric|min:0',
        ], $message);

        $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
            ->where('is_locked', false)
            ->firstOrFail();

        // Delete existing and re-create
        $rekamMedis->recordTindakan()->forceDelete();

        $items = $validated['tindakan'] ?? [];
        foreach ($items as $item) {
            RecordTindakan::create([
                'rekam_medis_id' => $rekamMedis->id,
                'tindakan_id' => $item['tindakan_id'],
                'harga_saat_ini' => $item['harga_saat_ini'],
                'jumlah' => $item['jumlah'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        $rekamMedis->update(['current_step' => 5]);

        return response()->json([
            'success' => true,
            'message' => 'Data tindakan berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Step 5: Obat/Resep — sync record_resep
     */
    private function handleStep5(Request $request)
    {
        $message = [
            'required' => 'wajib ada',
            'exists' => ':attribute tidak ditemukan',
            'array' => ':attribute harus berupa array',
            'numeric' => 'harus berupa angka',
            'integer' => 'harus berupa bilangan bulat',
            'min' => 'minimal :min',
        ];

        $validated = $request->validate([
            'rekam_medis_id' => 'required|exists:rekam_medis,id',
            'resep' => 'nullable|array',
            'resep.*.obat_id' => 'required|exists:master_obat,id',
            'resep.*.jumlah' => 'required|integer|min:1',
            'resep.*.harga_saat_ini' => 'required|numeric|min:0',
            'resep.*.subtotal' => 'required|numeric|min:0',
        ], $message);

        $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
            ->where('is_locked', false)
            ->firstOrFail();

        // Delete existing and re-create
        $rekamMedis->recordResep()->forceDelete();

        $items = $validated['resep'] ?? [];
        foreach ($items as $item) {
            RecordResep::create([
                'rekam_medis_id' => $rekamMedis->id,
                'obat_id' => $item['obat_id'],
                'jumlah' => $item['jumlah'],
                'harga_saat_ini' => $item['harga_saat_ini'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        // Step 5 is the last data step; step 6 is client-only summary
        $rekamMedis->update(['current_step' => 6]);

        return response()->json([
            'success' => true,
            'message' => 'Data obat/resep berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Generate a unique nomor ambulator.
     */
    private function generateNomorAmbulator(): int
    {
        $today = date('Ymd'); // contoh: 20260313

        // Cari record terakhir dengan prefix tanggal hari ini
        $lastRecord = RekamMedis::where('nomor_ambulator', 'like', $today . '%')
            ->orderBy('nomor_ambulator', 'desc')
            ->first();

        if ($lastRecord) {
            // Ambil 3 digit terakhir sebagai urutan
            $lastNumber = (int) substr($lastRecord->nomor_ambulator, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Gabungkan jadi integer: YYYYMMDD + urutan 3 digit
        return (int) ($today . str_pad($nextNumber, 3, '0', STR_PAD_LEFT));
    }

    /**
     * Display a specific medical record with all its details.
     */
    public function show($id): Response
    {
        $rekamMedis = RekamMedis::with([
            'hewan.pemilik',
            'hewan.jenis',
            'pemilik',
            'recordPemeriksaanFisik.pemeriksaanFisik',
            'recordDiagnosa.diagnosa',
            'recordTindakan.tindakan',
            'recordResep.obat',
            'invoice'
        ])->findOrFail($id);

        return Inertia::render('Dashboard/Search/detail-rekam-medis', [
            'record' => $rekamMedis,
        ]);
    }

    /**Delete the medical record with status draft */
    public function delete($id)
    {
        try{
            $rekamMedis = RekamMedis::where('is_locked', false)->findOrFail($id);
            $rekamMedis->delete();


            return response()->json([
                'success' => true,
                'message' => 'Rekam Medis Berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Finalize the medical record and generate an invoice.
     */
    public function finalize(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan' => 'required|string',
        ]);

        try {
            return DB::transaction(function () use ($validated, $id) {
                $rekamMedis = RekamMedis::with([
                    'hewan.pemilik',
                    'recordTindakan.tindakan',
                    'recordResep.obat'
                ])->where('is_locked', false)->findOrFail($id);

                $rekamMedis->update([
                    'catatan' => $validated['catatan'],
                    'status' => 'final',
                    'is_locked' => true,
                    'finalized_at' => now(),
                ]);

                // Calculate total from tindakan and resep
                $totalTindakan = $rekamMedis->recordTindakan->sum('subtotal');
                $totalResep = $rekamMedis->recordResep->sum('subtotal');
                $jumlahTotal = $totalTindakan + $totalResep;

                // Create Tagihan / Invoice
                $invoice = Invoice::create([
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'nama_penerima' => $rekamMedis->pemilik->nama_lengkap ?? 'Unknown',
                    'nama_hewan' => $rekamMedis->hewan->nama_hewan ?? 'Unknown',
                    'alamat' => $rekamMedis->pemilik->alamat ?? '-',
                    'nomor_telepon' => $rekamMedis->pemilik->nomor_telepon ?? '-',
                    'rekam_medis_id' => $rekamMedis->id,
                    'jumlah_total' => $jumlahTotal,
                    'status' => 'Belum Bayar',
                    'tanggal_pembayaran' => now(),
                    'metode_pembayaran' => null,
                ]);

                // Create Invoice Items from Tindakan
                foreach ($rekamMedis->recordTindakan as $tindakan) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_name' => $tindakan->tindakan->nama_tindakan,
                        'price_at_that_time' => $tindakan->harga_saat_ini,
                        'qty' => $tindakan->jumlah,
                        'subtotal' => $tindakan->subtotal,
                    ]);
                }

                // Create Invoice Items from Obat/Resep
                foreach ($rekamMedis->recordResep as $resep) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_name' => $resep->obat->nama_obat . ' (' . $resep->obat->satuan . ')',
                        'price_at_that_time' => $resep->harga_saat_ini,
                        'qty' => $resep->jumlah,
                        'subtotal' => $resep->subtotal,
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Rekam medis berhasil difinalisasi dan tagihan telah dibuat.',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memfinalisasi rekam medis: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate a unique invoice number.
     * format : YYYYMMDD + urutan 3 digit
     */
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
