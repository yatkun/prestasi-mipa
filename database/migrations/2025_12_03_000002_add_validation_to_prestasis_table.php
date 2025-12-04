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
            if (!Schema::hasColumn('prestasis', 'validated_by')) {
                $table->unsignedBigInteger('validated_by')->nullable()->after('status');
            }
            if (!Schema::hasColumn('prestasis', 'validated_at')) {
                $table->timestamp('validated_at')->nullable()->after('validated_by');
            }
            if (Schema::hasColumn('prestasis', 'validated_by')) {
                $table->foreign('validated_by')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestasis', function (Blueprint $table) {
            if (Schema::hasColumn('prestasis', 'validated_by')) {
                $table->dropForeignKeyIfExists(['validated_by']);
                $table->dropColumn('validated_by');
            }
            if (Schema::hasColumn('prestasis', 'validated_at')) {
                $table->dropColumn('validated_at');
            }
        });
    }
};
