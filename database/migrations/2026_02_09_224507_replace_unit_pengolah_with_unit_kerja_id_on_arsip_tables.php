<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['daftar_berkas', 'arsip_inaktif', 'arsip_usul_musnah'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->foreignId('unit_kerja_id')->nullable()->after('id')
                  ->constrained('unit_kerja')->nullOnDelete();
            });

            // Migrate existing data: match unit_pengolah text to unit_kerja.nama
            DB::statement("
                UPDATE {$table} AS a
                INNER JOIN unit_kerja AS uk ON a.unit_pengolah = uk.nama
                SET a.unit_kerja_id = uk.id
            ");

            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn('unit_pengolah');
            });
        }

        // arsip_vital: replace unit_kerja (text) with unit_kerja_id (FK)
        Schema::table('arsip_vital', function (Blueprint $table) {
            $table->foreignId('unit_kerja_id')->nullable()->after('id')
                  ->constrained('unit_kerja')->nullOnDelete();
        });

        DB::statement("
            UPDATE arsip_vital AS a
            INNER JOIN unit_kerja AS uk ON a.unit_kerja = uk.nama
            SET a.unit_kerja_id = uk.id
        ");

        Schema::table('arsip_vital', function (Blueprint $table) {
            $table->dropColumn('unit_kerja');
        });
    }

    public function down(): void
    {
        // arsip_vital: restore unit_kerja text
        Schema::table('arsip_vital', function (Blueprint $table) {
            $table->string('unit_kerja')->nullable()->after('nama_instansi');
        });

        DB::statement("
            UPDATE arsip_vital AS a
            INNER JOIN unit_kerja AS uk ON a.unit_kerja_id = uk.id
            SET a.unit_kerja = uk.nama
        ");

        Schema::table('arsip_vital', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn('unit_kerja_id');
        });

        $tables = ['daftar_berkas', 'arsip_inaktif', 'arsip_usul_musnah'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('unit_pengolah')->nullable()->after('id');
            });

            DB::statement("
                UPDATE {$table} AS a
                INNER JOIN unit_kerja AS uk ON a.unit_kerja_id = uk.id
                SET a.unit_pengolah = uk.nama
            ");

            Schema::table($table, function (Blueprint $t) {
                $t->dropForeign(['unit_kerja_id']);
                $t->dropColumn('unit_kerja_id');
            });
        }
    }
};
