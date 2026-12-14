<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('log_aktivitas_bimbingan')) {
            Schema::create('log_aktivitas_bimbingan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('skripsi_id')->constrained('skripsi_bimbingan')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('aksi', 100);
                $table->text('keterangan')->nullable();
                $table->timestamp('created_at')->nullable()->useCurrent();
            });
        }

        if (! Schema::hasTable('lampiran_draf')) {
            Schema::create('lampiran_draf', function (Blueprint $table) {
                $table->id();
                $table->foreignId('progres_id')->constrained('progres_skripsi')->cascadeOnDelete();
                $table->string('nama_file', 255);
                $table->string('path', 255);
                $table->unsignedInteger('ukuran_kb')->nullable();
                $table->timestamp('created_at')->nullable()->useCurrent();
            });
        }

        if (! Schema::hasTable('riwayat_status_revisi')) {
            Schema::create('riwayat_status_revisi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('revisi_id')->constrained('catatan_bimbingan_revisi')->cascadeOnDelete();
                $table->string('status_dari', 40)->nullable();
                $table->string('status_ke', 40);
                $table->text('catatan')->nullable();
                $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('created_at')->nullable()->useCurrent();
            });
        }

        if (! Schema::hasTable('jadwal_sidang')) {
            Schema::create('jadwal_sidang', function (Blueprint $table) {
                $table->id();
                $table->foreignId('skripsi_id')->constrained('skripsi_bimbingan')->cascadeOnDelete();
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai')->nullable();
                $table->string('ruang_atau_tautan', 255);
                $table->enum('status', ['dijadwalkan', 'selesai', 'dibatalkan'])->default('dijadwalkan');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('dokumen_skripsi')) {
            Schema::create('dokumen_skripsi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('skripsi_id')->constrained('skripsi_bimbingan')->cascadeOnDelete();
                $table->enum('jenis', ['draf', 'final', 'turnitin', 'sk']);
                $table->string('path', 255);
                $table->unsignedInteger('versi')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pengumuman')) {
            Schema::create('pengumuman', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 200);
                $table->text('isi');
                $table->enum('target_role', ['semua', 'mahasiswa', 'dosen', 'koordinator', 'kaprodi', 'admin'])->default('semua');
                $table->foreignId('penulis_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('tanggal');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('catatan_perwalian')) {
            Schema::create('catatan_perwalian', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
                $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
                $table->text('catatan');
                $table->date('tanggal');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_perwalian');
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('dokumen_skripsi');
        Schema::dropIfExists('jadwal_sidang');
        Schema::dropIfExists('riwayat_status_revisi');
        Schema::dropIfExists('lampiran_draf');
        Schema::dropIfExists('log_aktivitas_bimbingan');
    }
};
