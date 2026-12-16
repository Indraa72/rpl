<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 12)->unique();
            $table->string('merek', 50);
            $table->string('model', 60);
            $table->string('plat_nomor', 12)->unique();
            $table->string('jenis', 20);       // Mobil, Minibus, Motor, Pick-up
            $table->unsignedSmallInteger('tahun');
            $table->string('warna', 30);
            $table->string('transmisi', 10);   // Manual | Matic
            $table->unsignedTinyInteger('kapasitas');
            $table->unsignedInteger('tarif_harian');
            $table->string('status', 12)->default('tersedia'); // tersedia | disewa | perawatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
