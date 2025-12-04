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
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('nama');
            $table->string('judul_prestasi');
            $table->string('tingkat');
            $table->string('jurusan');
            $table->string('prodi');
            $table->string('tahun');
            $table->date('tanggal');
            $table->string('sertifikat')->nullable();
            $table->string('dok_sertifikat')->nullable();
            $table->string('penyerahan_hadiah')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('status')->default('Menunggu Validasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
