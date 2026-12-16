<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensus_rt', function (Blueprint $table) {
            $table->id();
            $table->string('rw', 10);
            $table->string('rt', 10);
            $table->integer('rumah')->default(0);
            $table->string('warung', 100)->default('0');
            $table->string('toko', 100)->default('0');
            $table->string('kos', 100)->default('0');
            $table->string('klinik', 100)->default('0');
            $table->string('perusahaan', 100)->default('0');
            $table->string('sekolah', 100)->default('0');
            $table->string('kontrakan', 100)->default('0');
            $table->string('lain_lain', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensus_rt');
    }
};
