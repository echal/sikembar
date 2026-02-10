<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArsipUsulMusnah extends Model
{
    use LogsActivity;

    protected $table = 'arsip_usul_musnah';

    protected string $activityModule = 'arsip_usul_musnah';
    protected string $activityLabel = 'Arsip usul musnah';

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
        'jangka_simpan',
        'dasar_pertimbangan_pemusnahan',
        'kategori_arsip',
        'status_usulan',
    ];

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }
}
