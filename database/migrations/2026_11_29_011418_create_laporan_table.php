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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('no_laporan');
            $table->unsignedTinyInteger('periode_bulan');
            $table->unsignedSmallInteger('periode_tahun');
            $table->unsignedInteger('total_kunjungan')->default(0);
            $table->unsignedInteger('total_rujukan')->default(0);
            $table->enum('status_kirim', ['draft', 'terkirim', 'diterima'])->default('draft');
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamps();

            $table->unique(['periode_bulan', 'periode_tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
