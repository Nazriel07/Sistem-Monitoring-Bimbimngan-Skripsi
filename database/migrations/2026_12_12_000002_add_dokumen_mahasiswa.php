<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mahasiswa') && !Schema::hasColumn('mahasiswa', 'dokumen_mahasiswa')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->string('dokumen_mahasiswa', 255)->nullable()->after('dosen_wali_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mahasiswa') && Schema::hasColumn('mahasiswa', 'dokumen_mahasiswa')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->dropColumn('dokumen_mahasiswa');
            });
        }
    }
};
