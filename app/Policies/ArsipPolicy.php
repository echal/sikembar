<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ArsipPolicy
{
    /**
     * super_admin bisa akses semua data.
     * Role lain hanya data unit sendiri.
     */
    public function view(User $user, Model $arsip): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Cek apakah arsip punya unit_kerja / unit_kerja_id
        $arsipUnit = $arsip->unit_kerja_id ?? null;

        if ($arsipUnit === null) {
            return true; // data tanpa unit → bisa diakses semua
        }

        return $user->unit_kerja_id === $arsipUnit;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super_admin', 'admin_unit', 'operator']);
    }

    public function update(User $user, Model $arsip): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isViewer()) {
            return false;
        }

        $arsipUnit = $arsip->unit_kerja_id ?? null;

        if ($arsipUnit === null) {
            return $user->canManageArsip();
        }

        return $user->unit_kerja_id === $arsipUnit;
    }

    public function delete(User $user, Model $arsip): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if (!$user->isAdminUnit()) {
            return false;
        }

        $arsipUnit = $arsip->unit_kerja_id ?? null;

        if ($arsipUnit === null) {
            return true;
        }

        return $user->unit_kerja_id === $arsipUnit;
    }
}
