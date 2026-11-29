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
        Schema::create('pemeriksaan_lansia', function (Blueprint $table) {
            $table->unsignedBigInteger('no_kunjungan')->primary();
            $table->decimal('imt', 4, 1)->nullable();
            $table->unsignedSmallInteger('gula_darah')->nullable();
            $table->unsignedSmallInteger('kolesterol')->nullable();
            $table->string('tes_mental')->nullable();
            $table->string('hasil_screening')->nullable();
            $table->string('status_imunisasi')->nullable();
            $table->timestamps();

            $table->foreign('no_kunjungan')->references('no_kunjungan')->on('kunjungan')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_lansia');
    }
};
