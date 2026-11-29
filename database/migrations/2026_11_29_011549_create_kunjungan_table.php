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
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id('no_kunjungan');

            // kunci tamu
            $table->char('nik', 16);
            $table->string('kode_kader', 10);
            $table->string('kode_petugas', 10)->nullable();
            $table->unsignedBigInteger('no_jadwal');
            $table->unsignedBigInteger('no_laporan')->nullable();

            // data umum kunjungan
            $table->date('tanggal');
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->string('tensi', 10)->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('status_rujukan')->default(false);
            $table->boolean('status_pmt')->default(false);
            $table->enum('status_tahap', ['dasar', 'selesai'])->default('dasar');
            $table->timestamps();

            $table->foreign('nik')->references('nik')->on('pengunjung')->restrictOnDelete();
            $table->foreign('kode_kader')->references('kode_petugas')->on('petugas')->restrictOnDelete();
            $table->foreign('kode_petugas')->references('kode_petugas')->on('petugas')->nullOnDelete();
            $table->foreign('no_jadwal')->references('no_jadwal')->on('jadwal')->restrictOnDelete();
            $table->foreign('no_laporan')->references('no_laporan')->on('laporan')->nullOnDelete();

            $table->index(['nik', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
