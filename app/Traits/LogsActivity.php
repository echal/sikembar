<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            if (!auth()->check()) return;

            $modul = $model->getActivityModule();
            $label = $model->getActivityLabel();

            ActivityLog::log('tambah', $modul, "{$label} baru ditambahkan", $model);
        });

        static::updated(function ($model) {
            if (!auth()->check()) return;

            $modul = $model->getActivityModule();
            $label = $model->getActivityLabel();

            ActivityLog::log('ubah', $modul, "{$label} diperbarui", $model);
        });

        static::deleted(function ($model) {
            if (!auth()->check()) return;

            $modul = $model->getActivityModule();
            $label = $model->getActivityLabel();

            ActivityLog::log('hapus', $modul, "{$label} dihapus", $model);
        });
    }

    public function getActivityModule(): string
    {
        return property_exists($this, 'activityModule')
            ? $this->activityModule
            : $this->getTable();
    }

    public function getActivityLabel(): string
    {
        return property_exists($this, 'activityLabel')
            ? $this->activityLabel
            : str_replace('_', ' ', ucfirst($this->getTable()));
    }
}
