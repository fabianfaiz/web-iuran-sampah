<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran_warga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')->constrained('warga')->onDelete('restrict');
            $table->foreignId('periode_id')->constrained('periode')->onDelete('restrict');
            $table->foreignId('rt_id')->constrained('rts')->onDelete('restrict');
            $table->unsignedBigInteger('dicatat_oleh')->nullable(); // user_id ketua RT
            $table->unsignedInteger('nominal'); // nominal iuran yang dibayar
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['belum_bayar', 'sudah_bayar', 'dispensasi'])->default('belum_bayar');
            $table->string('metode_bayar', 30)->default('tunai'); // tunai, transfer
            $table->string('no_kwitansi', 50)->unique()->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['warga_id', 'periode_id']); // 1 warga 1 periode
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran_warga');
    }
};
