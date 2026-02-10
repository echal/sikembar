<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaftarBerkas extends Model
{
    use LogsActivity;

    protected $table = 'daftar_berkas';

    protected string $activityModule = 'arsip_aktif';
    protected string $activityLabel = 'Arsip aktif';

    protected $fillable = [
        'tahun',
        'unit_kerja_id',
        'kode_klasifikasi',
        'nomor_berkas',
        'uraian_berkas',
        'kurun_waktu',
        'jumlah_berkas',
        'keterangan',
    ];

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function isiBerkas(): HasMany
    {
        return $this->hasMany(DaftarIsiBerkas::class, 'daftar_berkas_id');
    }
}
