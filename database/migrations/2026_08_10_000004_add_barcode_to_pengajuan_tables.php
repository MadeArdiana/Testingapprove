<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_atasan', function (Blueprint $table) {
            $table->string('barcode')->nullable()->after('rejected_at');
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            $table->string('direktur_barcode')->nullable()->after('approved_direksi_at');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_atasan', function (Blueprint $table) {
            $table->dropColumn('barcode');
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            $table->dropColumn('direktur_barcode');
        });
    }
};
