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
        Schema::table('prestasis', function (Blueprint $table) {
            // Menambah kolom dokumentasi kegiatan
            if (!Schema::hasColumn('prestasis', 'dokumentasi_kegiatan')) {
                $table->string('dokumentasi_kegiatan')->nullable()->after('penyerahan_hadiah')->comment('Link atau path dokumentasi kegiatan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestasis', function (Blueprint $table) {
            if (Schema::hasColumn('prestasis', 'dokumentasi_kegiatan')) {
                $table->dropColumn('dokumentasi_kegiatan');
            }
        });
    }
};
