<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipInaktif extends Model
{
    use LogsActivity;

    protected $table = 'arsip_inaktif';

    protected string $activityModule = 'arsip_inaktif';
    protected string $activityLabel = 'Arsip inaktif';

    protected $fillable = [
        'unit_kerja_id',
        'nomor_arsip',
        'kode_klasifikasi',
        'uraian_informasi_arsip',
        'kurun_waktu',
        'tingkat_perkembangan',
        'jumlah',
        'kondisi_berkas',
        'nomor_definitif_boks',
        'lokasi_simpan',
        'jangka_simpan_nasib_akhir',
        'kategori_arsip',
        'dokumen_digital',
    ];

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }
}
