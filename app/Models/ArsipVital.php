<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipVital extends Model
{
    use LogsActivity;

    protected $table = 'arsip_vital';

    protected string $activityModule = 'arsip_vital';
    protected string $activityLabel = 'Arsip vital';

    protected $fillable = [
        'nama_instansi',
        'unit_kerja_id',
        'nomor_arsip',
        'jenis_arsip',
        'uraian',
        'tahun',
        'jenis_series_arsip',
        'media_simpan_rekam',
        'media_simpan',
        'volume',
        'kurun_waktu',
        'jangka_simpan',
        'status_hukum',
        'lokasi_simpan',
        'metode_pelindung',
        'keterangan',
        'dokumen_url',
        'link_dokumen',
    ];

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }
}
