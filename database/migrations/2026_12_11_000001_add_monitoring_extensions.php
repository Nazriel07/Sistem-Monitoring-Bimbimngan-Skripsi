<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('catatan_bimbingan_revisi')) {
            Schema::table('catatan_bimbingan_revisi', function (Blueprint $table) {
                if (!Schema::hasColumn('catatan_bimbingan_revisi', 'balasan_mahasiswa')) {
                    $table->text('balasan_mahasiswa')->nullable()->after('ringkasan_catatan');
                }
                if (!Schema::hasColumn('catatan_bimbingan_revisi', 'balasan_at')) {
                    $table->dateTime('balasan_at')->nullable()->after('balasan_mahasiswa');
                }
            });
        }

        if (Schema::hasTable('mahasiswa')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                if (!Schema::hasColumn('mahasiswa', 'prodi')) {
                    $table->string('prodi', 120)->default('Pendidikan Ilmu Komputer')->after('angkatan');
                }
                if (!Schema::hasColumn('mahasiswa', 'dokumen_mahasiswa')) {
                    $table->string('dokumen_mahasiswa', 255)->nullable()->after('dosen_wali_id');
                }
            });
        }

        if (Schema::hasTable('booking_bimbingan')) {
            Schema::table('booking_bimbingan', function (Blueprint $table) {
                if (!Schema::hasColumn('booking_bimbingan', 'mode_pertemuan')) {
                    $table->enum('mode_pertemuan', ['tatap_muka', 'online'])->default('tatap_muka')->after('topik_bahasan');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('catatan_bimbingan_revisi')) {
            Schema::table('catatan_bimbingan_revisi', function (Blueprint $table) {
                if (Schema::hasColumn('catatan_bimbingan_revisi', 'balasan_at')) {
                    $table->dropColumn('balasan_at');
                }
                if (Schema::hasColumn('catatan_bimbingan_revisi', 'balasan_mahasiswa')) {
                    $table->dropColumn('balasan_mahasiswa');
                }
            });
        }

        if (Schema::hasTable('mahasiswa') && Schema::hasColumn('mahasiswa', 'prodi')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->dropColumn('prodi');
            });
        }

        if (Schema::hasTable('booking_bimbingan') && Schema::hasColumn('booking_bimbingan', 'mode_pertemuan')) {
            Schema::table('booking_bimbingan', function (Blueprint $table) {
                $table->dropColumn('mode_pertemuan');
            });
        }
    }
};
