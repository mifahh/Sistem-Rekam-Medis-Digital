<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilesPenunjang extends Model
{
    protected $table = 'files_penunjang';

    protected $fillable = [
        'record_pemeriksaan_penunjang_id',
        'uploaded_by',
        'nama_file_asli',
        'nama_file_disk',
        'path_file',
        'mime_type',
        'extension',
        'ukuran_file',
        'tipe_file',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * Relationship to RecordPemeriksaanPenunjang
     */
    public function recordPemeriksaanPenunjang()
    {
        return $this->belongsTo(RecordPemeriksaanPenunjang::class);
    }

    /**
     * Relationship to User (who uploaded)
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
