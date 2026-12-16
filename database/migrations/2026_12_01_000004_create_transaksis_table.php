<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 20)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('pelanggan_id')->constrained()->restrictOnDelete();
            $table->foreignId('kendaraan_id')->constrained()->restrictOnDelete();
            $table->date('tgl_sewa');
            $table->date('tgl_kembali_rencana');
            $table->date('tgl_kembali_aktual')->nullable();
            $table->unsignedTinyInteger('lama_hari');
            $table->unsignedInteger('tarif_harian');   // salinan tarif saat transaksi
            $table->unsignedInteger('total_sewa');
            $table->unsignedInteger('dibayar');
            $table->unsignedInteger('kembalian')->default(0);
            $table->unsignedSmallInteger('hari_terlambat')->default(0);
            $table->unsignedInteger('denda')->default(0);
            $table->unsignedInteger('bayar_denda')->default(0);
            $table->string('status', 10)->default('berjalan'); // berjalan | selesai | batal
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->index('tgl_sewa');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
