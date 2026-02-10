<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'unit_kerja',
        'aksi',
        'modul',
        'keterangan',
        'model_type',
        'model_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $aksi, string $modul, string $keterangan, ?Model $model = null): static
    {
        $user = auth()->user();

        return static::create([
            'user_id'    => $user?->id,
            'user_name'  => $user?->name ?? 'System',
            'unit_kerja' => $user?->unitKerja?->nama,
            'aksi'       => $aksi,
            'modul'      => $modul,
            'keterangan' => $keterangan,
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model?->id,
        ]);
    }
}
