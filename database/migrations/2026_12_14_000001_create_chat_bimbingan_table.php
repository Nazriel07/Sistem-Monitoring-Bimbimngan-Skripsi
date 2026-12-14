<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('chat_bimbingan')) {
            return;
        }

        Schema::create('chat_bimbingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skripsi_id')->constrained('skripsi_bimbingan')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->enum('pengirim', ['dosen', 'mahasiswa']);
            $table->text('isi_pesan');
            $table->dateTime('dibaca_at')->nullable();
            $table->timestamps();

            $table->index(['skripsi_id', 'dosen_id', 'created_at'], 'idx_chat_thread');
            $table->index(['dosen_id', 'mahasiswa_id', 'dibaca_at'], 'idx_chat_belum_dibaca');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_bimbingan');
    }
};
