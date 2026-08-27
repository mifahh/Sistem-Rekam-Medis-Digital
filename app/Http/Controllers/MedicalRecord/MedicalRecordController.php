<?php

namespace App\Http\Controllers\MedicalRecord;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use App\Models\RecordPemeriksaanFisik;
use App\Models\RecordPemeriksaanPenunjang;
use App\Models\RecordDiagnosa;
use App\Models\RecordTindakan;
use App\Models\RecordResep;
use App\Models\Hewan;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use App\Helpers\InvoiceHelper;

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
    public function getDraft(Request $request)
    {
        try {
            $user = Auth::user();
            $perPage = max(1, (int) $request->query('per_page', 5));
            $page = max(1, (int) $request->query('page', 1));

            $draftQuery = RekamMedis::where('user_id', $user->id)
                ->where('status', 'draft')
                ->where('is_locked', false)
                ->where('current_step', '<', 7)
                ->with([
                    'dokter',
                    'hewan.pemilik',
                    'hewan.jenis',
                    'recordPemeriksaanFisik.pemeriksaanFisik',
                    'recordPemeriksaanPenunjang.pemeriksaanPenunjang',
                    'recordPemeriksaanPenunjang.filesPenunjang',
                    'recordDiagnosa.diagnosa',
                    'recordTindakan.tindakan',
                    'recordResep.obat',
                ])
                ->orderBy('updated_at', 'desc');

            $drafts = $draftQuery->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'draft' => $drafts->first(),
                'drafts' => [
                    'data' => $drafts->items(),
                    'current_page' => $drafts->currentPage(),
                    'last_page' => $drafts->lastPage(),
                    'per_page' => $drafts->perPage(),
                    'total' => $drafts->total(),
                    'from' => $drafts->firstItem(),
                    'to' => $drafts->lastItem(),
                ],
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
                    'dokter',
                    'hewan.pemilik',
                    'hewan.jenis',
                    'recordPemeriksaanFisik.pemeriksaanFisik',
                    'recordPemeriksaanPenunjang.pemeriksaanPenunjang',
                    'recordPemeriksaanPenunjang.filesPenunjang',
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
            // $rekamMedis->recordPemeriksaanFisik()->forceDelete();
            // $rekamMedis->recordDiagnosa()->forceDelete();
            // $rekamMedis->recordTindakan()->forceDelete();
            // $rekamMedis->recordResep()->forceDelete();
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
            'string' => ':attribute harus berupa kata',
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
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'tujuan' => 'nullable|string|max:255',
            'anamnesis' => 'required|string',
            'suhu' => 'required|numeric|min:0|max:100',
            'berat_badan' => 'required|numeric|min:0',
        ], $message);

        // Get hewan
        $hewan = Hewan::findOrFail($validated['hewan_id']);

        $data = [
            'hewan_id' => $validated['hewan_id'],
            'usia' => $validated['usia'] ?? $hewan->usia ?? null,
            'ciri_fisik' => $validated['ciri_fisik'] ?? $hewan->ciri_fisik ?? null,
            'user_id' => $validated['user_id'],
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
            $newUsia = $validated['usia'] ?? $hewan->usia;
            $newCiriFisik = $validated['ciri_fisik'] ?? $hewan->ciri_fisik;

            if (!is_null($validated['usia']) || !is_null($validated['ciri_fisik'])) {
                if (($newUsia > $hewan->usia) || ($newCiriFisik !== $hewan->ciri_fisik)) {
                    $hewan->update([
                        'usia' => $newUsia,
                        'ciri_fisik' => $newCiriFisik,
                    ]);
                }
            }

            $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
                ->where('is_locked', false)
                ->firstOrFail();
            $rekamMedis->update($data);
        } else {
            $data['nomor_ambulator'] = $this->generateNomorAmbulator();
            $rekamMedis = RekamMedis::create($data);
        }

        $rekamMedis->load('hewan.pemilik', 'hewan.jenis');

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

        // //if no abnormal delete pemeriksaan penunjang
        // if (!collect($items)->contains('hasil', 'Abnormal')) {
        //     $rekamMedis->recordPemeriksaanPenunjang()->forceDelete();
        //     $rekamMedis->update(['current_step' => 4]);
        // }

        $rekamMedis->update(['current_step' => 3]);

        return response()->json([
            'success' => true,
            'message' => 'Data pemeriksaan fisik berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Step 2.5: Pemeriksaan Penunjang — optional supporting examinations with file uploads
     */
    private function handleStep3(Request $request)
    {
        $message = [
            'required' => 'wajib ada',
            'exists' => ':attribute tidak ditemukan',
            'string' => 'harus berupa string',
            'max' => 'maksimal :max karakter',
            'array' => ':attribute harus berupa array',
            'numeric' => 'harus berupa angka',
            'min' => 'minimal :min',
            'file' => 'harus berupa file',
            'mimes' => 'format file tidak didukung (PDF, Word, Gambar saja)',
            'max_file' => 'ukuran file maksimal 10MB',
        ];

        $validated = $request->validate([
            'rekam_medis_id' => 'required|exists:rekam_medis,id',
            'pemeriksaan_penunjang' => 'nullable|array',
            'pemeriksaan_penunjang.*.pemeriksaan_penunjang_id' => 'required|exists:master_pemeriksaan_penunjang,id',
            'pemeriksaan_penunjang.*.keterangan' => 'nullable|string|max:500',
            'pemeriksaan_penunjang.*.files' => 'nullable|array',
            'pemeriksaan_penunjang.*.files.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240',
            'pemeriksaan_penunjang.*.files_to_delete' => 'nullable|array',
            'pemeriksaan_penunjang.*.files_to_delete.*' => 'numeric|exists:files_penunjang,id',
        ], $message);

        $rekamMedis = RekamMedis::where('id', $validated['rekam_medis_id'])
            ->where('is_locked', false)
            ->firstOrFail();

        $existingRecords = $rekamMedis->recordPemeriksaanPenunjang()->with('filesPenunjang')->get()->keyBy('pemeriksaan_penunjang_id');

        $existingRecords->each(function ($record) {
            $record->filesPenunjang->each(function ($file) {
                Storage::disk('public')->delete($file->path_file);
                $file->delete();
            });

            $record->delete();
        });

        // Soft-delete existing records, then re-create
        $rekamMedis->recordPemeriksaanPenunjang()->forceDelete();


        $items = $validated['pemeriksaan_penunjang'] ?? [];
        foreach ($items as $index => $item) {
            $recordPenunjang = null;

            $recordPenunjang = RecordPemeriksaanPenunjang::create([
                'rekam_medis_id' => $rekamMedis->id,
                'pemeriksaan_penunjang_id' => $item['pemeriksaan_penunjang_id'],
                'keterangan' => $item['keterangan'] ?? null,
            ]);

            $handledRecordIds[] = $recordPenunjang->id;

            if ($request->hasFile("pemeriksaan_penunjang.{$index}.files")) {
                $files = $request->file("pemeriksaan_penunjang.{$index}.files");
                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $file) {
                    $this->storeFilePenunjang($recordPenunjang->id, $file);
                }
            }
        }

        // Update current step - step 3 (penunjang) completes, move to step 4
        $rekamMedis->update(['current_step' => 4]);

        return response()->json([
            'success' => true,
            'message' => 'Data pemeriksaan penunjang berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Delete a file for pemeriksaan penunjang
     */
    public function deleteFilePenunjang($fileId)
    {
        try{
            $fileRecord = \App\Models\FilesPenunjang::findOrFail($fileId);

            if ($fileRecord) {
                Storage::disk('public')->delete($fileRecord->path_file);
                $fileRecord->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'File pemeriksaan penunjang berhasil dihapus',
            ]);
        } catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        } catch(\Throwable $e){
            // \Log::error($e);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Store a file for pemeriksaan penunjang
     */
    private function storeFilePenunjang($recordPenunjangId, $file)
    {
        try {
            // Validate file
            if (!$file || !$file->isValid()) {
                throw new \Exception('File tidak valid');
            }

            // Get file information
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();

            // Validate file size (max 10MB)
            $maxSize = 10 * 1024 * 1024;
            if ($fileSize > $maxSize) {
                throw new \Exception('Ukuran file terlalu besar (maksimal 10MB)');
            }

            // Generate unique filename
            $diskFileName = Str::uuid() . '.' . $extension;
            $directory = 'pemeriksaan_penunjang';

            // Store file using Laravel's store method
            $path = $file->storeAs($directory, $diskFileName, 'public');

            if (!$path) {
                throw new \Exception('Gagal menyimpan file ke storage');
            }

            // Create file record in database
            if (class_exists('App\Models\FilesPenunjang')) {
                \App\Models\FilesPenunjang::create([
                    'record_pemeriksaan_penunjang_id' => $recordPenunjangId,
                    'uploaded_by' => Auth::user()->id,
                    'nama_file_asli' => $originalName,
                    'nama_file_disk' => $diskFileName,
                    'path_file' => $path,
                    'mime_type' => $mimeType,
                    'extension' => $extension,
                    'ukuran_file' => $fileSize,
                    'tipe_file' => 'Hasil',
                ]);
            }

            return true;
        } catch (\Exception $e) {
            // \Log::error('Error storing pemeriksaan penunjang file: ' . $e->getMessage());
            throw $e; // Throw exception untuk ditangkap oleh storeStep
        }
    }
    private function handleStep4(Request $request)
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

        $rekamMedis->update(['current_step' => 5]);

        return response()->json([
            'success' => true,
            'message' => 'Data diagnosa berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Step 5: Terapi/Tindakan — sync record_tindakan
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
            'tindakan' => 'nullable|array',
            'tindakan.*.tindakan_id' => 'required|exists:master_tindakan,id',
            'tindakan.*.jumlah' => 'required|integer|min:1',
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
                'jumlah' => $item['jumlah'],
            ]);
        }

        $rekamMedis->update(['current_step' => 6]);

        return response()->json([
            'success' => true,
            'message' => 'Data tindakan berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Step 6: Obat/Resep — sync record_resep
     */
    private function handleStep6(Request $request)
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
            ]);
        }

        // Step 6 is the last data step; step 7 is client-only summary
        $rekamMedis->update(['current_step' => 7]);

        return response()->json([
            'success' => true,
            'message' => 'Data obat/resep berhasil disimpan',
            'rekam_medis_id' => $rekamMedis->id,
        ]);
    }

    /**
     * Generate a unique nomor ambulator.
     */
    private function generateNomorAmbulator(): string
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

        // Gabungkan jadi string: YYYYMMDD + urutan 3 digit
        return (string) ($today . str_pad($nextNumber, 3, '0', STR_PAD_LEFT));
    }

    /**
     * Display a specific medical record with all its details.
     */
    public function show($id): Response
    {
        $rekamMedis = RekamMedis::with([
            'dokter',
            'hewan.pemilik',
            'hewan.jenis',
            'recordPemeriksaanFisik.pemeriksaanFisik',
            'recordPemeriksaanPenunjang.pemeriksaanPenunjang',
            'recordPemeriksaanPenunjang.filesPenunjang',
            'recordDiagnosa.diagnosa',
            'recordTindakan.tindakan',
            'recordResep.obat',
        ])->findOrFail($id);

        return Inertia::render('Dashboard/Search/detail-rekam-medis', [
            'record' => $rekamMedis,
        ]);
    }

    public function print($id): Response
    {
        $rekamMedis = RekamMedis::with([
            'dokter',
            'hewan.pemilik',
            'hewan.jenis',
            'recordPemeriksaanFisik.pemeriksaanFisik',
            'recordPemeriksaanPenunjang.pemeriksaanPenunjang',
            'recordPemeriksaanPenunjang.filesPenunjang',
            'recordDiagnosa.diagnosa',
            'recordTindakan.tindakan',
            'recordResep.obat',
        ])->findOrFail($id);

        return Inertia::render('Dashboard/Print/PrintDetailRekamMedis', [
            'record' => $rekamMedis,
        ]);
    }

    /**
     * Generate an invoice from an existing medical record without finalizing it.
     */
    public function generateInvoice(Request $request, $id)
    {
        $messages = [
            'required' => ':attribute wajib diisi',
            'max' => ':attribute tidak boleh lebih dari :max karakter',
            'min' => ':attribute tidak boleh kurang dari :min karakter',
            'string' => ':attribute harus berupa teks',
            'regex' => ':attribute tidak valid',
            'numeric' => ':attribute harus berupa angka',
        ];

        $validated = $request->validate([
            'catatan' => 'nullable|string',
            'harga_jasa_dokter' => 'required|numeric|min:0',
            'nama_penerima' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'nomor_telepon' => 'nullable|string|max:20|regex:/^08[0-9]{8,11}$/',
        ], $messages);

        try {
            return DB::transaction(function () use ($validated, $id) {
                $rekamMedis = RekamMedis::with([
                    'hewan.pemilik',
                    'recordTindakan.tindakan',
                    'recordPemeriksaanPenunjang.pemeriksaanPenunjang',
                    'recordPemeriksaanPenunjang.filesPenunjang',
                    'recordResep.obat',
                ])->findOrFail($id);

                $totalTindakan = $rekamMedis->recordTindakan->sum(function ($item) {
                    return $item->subtotal ?? ($item->tindakan->harga_dasar * $item->jumlah);
                });
                $totalPemeriksaanPenunjang = $rekamMedis->recordPemeriksaanPenunjang->sum(function ($item) {
                    return ($item->pemeriksaanPenunjang->harga_dasar ?? 0) * ($item->jumlah ?? 1);
                });
                $totalResep = $rekamMedis->recordResep->sum(function ($item) {
                    return $item->subtotal ?? ($item->obat->harga_satuan * $item->jumlah);
                });
                $jumlahTotal = $totalTindakan + $totalPemeriksaanPenunjang + $totalResep + $validated['harga_jasa_dokter'];

                $invoice = Invoice::create([
                    'invoice_number' => InvoiceHelper::generateInvoiceNumber(),
                    'pemilik_id' => $rekamMedis->hewan->pemilik->id ?? null,
                    'nama_penerima' => $validated['nama_penerima'] ?? $rekamMedis->hewan->pemilik->nama_lengkap,
                    'hewan_id' => $rekamMedis->hewan->id,
                    'alamat' => $validated['alamat'] ?? $rekamMedis->hewan->pemilik->alamat,
                    'nomor_telepon' => $validated['nomor_telepon'] ?? $rekamMedis->hewan->pemilik->nomor_telepon,
                    'harga_jasa_dokter' => $validated['harga_jasa_dokter'],
                    'jumlah_total' => $jumlahTotal,
                    'status' => 'Belum Bayar',
                    'tanggal_pembayaran' => now(),
                    'metode_pembayaran' => null,
                ]);

                foreach ($rekamMedis->recordTindakan as $tindakan) {
                    $price = $tindakan->tindakan->harga_dasar;
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_name' => 'tindakan_' . $tindakan->tindakan->nama_tindakan,
                        'price_at_that_time' => $price,
                        'qty' => $tindakan->jumlah,
                        'subtotal' => $price * $tindakan->jumlah,
                    ]);
                }

                foreach ($rekamMedis->recordPemeriksaanPenunjang as $penunjang) {
                    $price = $penunjang->pemeriksaanPenunjang->harga_dasar;
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_name' => 'pemeriksaan_' . $penunjang->pemeriksaanPenunjang->nama_pemeriksaan_penunjang,
                        'price_at_that_time' => $price,
                        'qty' => $penunjang->jumlah ?? 1,
                        'subtotal' => $price * ($penunjang->jumlah ?? 1),
                    ]);
                }

                foreach ($rekamMedis->recordResep as $resep) {
                    $price = $resep->obat->harga_satuan;
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'item_name' => 'resep_' . $resep->obat->nama_obat . ' (' . $resep->obat->satuan . ')',
                        'price_at_that_time' => $price,
                        'qty' => $resep->jumlah,
                        'subtotal' => $price * $resep->jumlah,
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Invoice berhasil dibuat dari rekam medis.',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat invoice: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Finalize the medical record without generating an invoice.
     */
    public function finalize(Request $request, $id)
    {
        $messages = [
            'required' => ':attribute wajib diisi',
            'max' => ':attribute tidak boleh lebih dari :max karakter',
            'min' => ':attribute tidak boleh kurang dari :min karakter',
            'string' => ':attribute harus berupa teks',
            'regex' => ':attribute tidak valid',
            'numeric' => ':attribute harus berupa angka',
        ];

        $validated = $request->validate([
            'catatan' => 'required|string',
        ], $messages);

        try {
            return DB::transaction(function () use ($validated, $id) {
                $rekamMedis = RekamMedis::where('is_locked', false)->findOrFail($id);

                $rekamMedis->update([
                    'catatan' => $validated['catatan'],
                    'status' => 'final',
                    'is_locked' => true,
                    'finalized_at' => now(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Rekam medis berhasil difinalisasi.',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memfinalisasi rekam medis: ' . $e->getMessage(),
            ], 500);
        }
    }
}
