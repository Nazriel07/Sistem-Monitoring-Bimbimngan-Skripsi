<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('progres_skripsi') && ! Schema::hasColumn('progres_skripsi', 'file_draf_skripsi')) {
            Schema::table('progres_skripsi', function (Blueprint $table) {
                $table->string('file_draf_skripsi', 255)->nullable()->after('tautan_google_docs');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('progres_skripsi') && Schema::hasColumn('progres_skripsi', 'file_draf_skripsi')) {
            Schema::table('progres_skripsi', function (Blueprint $table) {
                $table->dropColumn('file_draf_skripsi');
            });
        }
    }
};
