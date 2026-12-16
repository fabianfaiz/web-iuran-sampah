<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rt_id')->constrained('rts')->onDelete('restrict');
            $table->foreignId('kategori_tarif_id')->constrained('kategori_tarif')->onDelete('restrict');
            $table->string('nik', 16)->unique()->nullable();
            $table->string('nama_kepala_keluarga');
            $table->string('alamat')->nullable();
            $table->string('no_kk', 16)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->unsignedInteger('tarif_bulanan')->default(0); // specific rate for this resident
            $table->enum('status', ['aktif', 'nonaktif', 'pindah'])->default('aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warga');
    }
};
