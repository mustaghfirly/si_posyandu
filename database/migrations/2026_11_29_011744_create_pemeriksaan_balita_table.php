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
        Schema::create('pemeriksaan_balita', function (Blueprint $table) {
            $table->unsignedBigInteger('no_kunjungan')->primary();
            $table->string('status_gizi', 50)->nullable();
            $table->string('imunisasi')->nullable();
            $table->timestamps();

            $table->foreign('no_kunjungan')->references('no_kunjungan')->on('kunjungan')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_balita');
    }
};
