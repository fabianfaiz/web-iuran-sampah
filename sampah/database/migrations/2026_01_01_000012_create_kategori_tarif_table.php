<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_tarif', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori'); // e.g. Rumah Tangga, Industri, dll
            $table->string('tarif'); // e.g. Rp 5.000 - Rp 20.000
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_tarif');
    }
};
