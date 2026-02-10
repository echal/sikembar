<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DaftarIsiBerkas extends Model
{
    protected $table = 'daftar_isi_berkas';

    protected $fillable = [
        'daftar_berkas_id',
        'nomor_item',
        'kode_klasifikasi',
        'uraian_informasi_arsip',
        'tanggal',
        'jumlah',
        'klasifikasi_keamanan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function daftarBerkas(): BelongsTo
    {
        return $this->belongsTo(DaftarBerkas::class, 'daftar_berkas_id');
    }
}
