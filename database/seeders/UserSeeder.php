<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin (tanpa unit kerja)
        User::firstOrCreate(
            ['email' => 'admin@sikembar.go.id'],
            [
                'name'           => 'Super Administrator',
                'password'       => Hash::make('sikembar2026'),
                'role'           => 'super_admin',
                'unit_kerja_id'  => null,
                'status'         => true,
            ]
        );

        // Admin Unit - Tata Usaha
        $tuUnit = \App\Models\UnitKerja::where('kode', 'TU')->first();
        if ($tuUnit) {
            User::firstOrCreate(
                ['email' => 'admin.tu@sikembar.go.id'],
                [
                    'name'           => 'Admin Tata Usaha',
                    'password'       => Hash::make('sikembar2026'),
                    'role'           => 'admin_unit',
                    'unit_kerja_id'  => $tuUnit->id,
                    'status'         => true,
                ]
            );

            // Operator TU
            User::firstOrCreate(
                ['email' => 'operator.tu@sikembar.go.id'],
                [
                    'name'           => 'Operator Tata Usaha',
                    'password'       => Hash::make('sikembar2026'),
                    'role'           => 'operator',
                    'unit_kerja_id'  => $tuUnit->id,
                    'status'         => true,
                ]
            );

            // Viewer TU
            User::firstOrCreate(
                ['email' => 'viewer.tu@sikembar.go.id'],
                [
                    'name'           => 'Viewer Tata Usaha',
                    'password'       => Hash::make('sikembar2026'),
                    'role'           => 'viewer',
                    'unit_kerja_id'  => $tuUnit->id,
                    'status'         => true,
                ]
            );
        }
    }
}
