<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin_unit', 'operator', 'viewer'])
                  ->default('viewer')->after('name');
            $table->foreignId('unit_kerja_id')->nullable()->after('role')
                  ->constrained('unit_kerja')->nullOnDelete();
            $table->boolean('status')->default(true)->after('unit_kerja_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn(['role', 'unit_kerja_id', 'status']);
        });
    }
};
