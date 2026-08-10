<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_sub_app', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->foreignId('sub_app_id')->constrained('sub_apps')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['pengajuan_id', 'sub_app_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_sub_app');
    }
};
