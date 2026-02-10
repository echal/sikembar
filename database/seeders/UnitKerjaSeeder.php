<?php

namespace Database\Seeders;

use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['kode' => 'TU',    'nama' => 'Bagian Tata Usaha / Sekretariat'],
            ['kode' => 'PEND',  'nama' => 'Bidang Pendidikan Madrasah'],
            ['kode' => 'PAIS',  'nama' => 'Bidang Pendidikan Agama Islam'],
            ['kode' => 'PONPES','nama' => 'Bidang Pondok Pesantren'],
            ['kode' => 'PHU',   'nama' => 'Bidang Penyelenggaraan Haji dan Umrah'],
            ['kode' => 'BIMAS', 'nama' => 'Bidang Bimbingan Masyarakat Islam'],
            ['kode' => 'ZAWA',  'nama' => 'Bidang Pengelolaan Zakat dan Wakaf'],
        ];

        foreach ($units as $unit) {
            UnitKerja::firstOrCreate(
                ['kode' => $unit['kode']],
                ['nama' => $unit['nama'], 'aktif' => true]
            );
        }
    }
}
