<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nama unique index yang dibuat migration ini.
     */
    private const NAMA_INDEX = 'tagihan_pendaftaran_jenis_unique';

    /**
     * Run the migrations.
     *
     * Menegakkan aturan "satu pendaftaran hanya boleh memiliki satu tagihan
     * untuk setiap jenis tagihan" pada tingkat database, sehingga pembuatan
     * tagihan otomatis tetap idempotent meski ada permintaan bersamaan.
     *
     * Migration ini hanya menambahkan unique index; tidak mengubah kolom,
     * foreign key, nominal, status, maupun data tagihan yang sudah ada.
     */
    public function up(): void
    {
        Schema::table('tagihan', function (Blueprint $table) {
            $table->unique(['pendaftaran_id', 'jenis_tagihan'], self::NAMA_INDEX);
        });
    }

    /**
     * Reverse the migrations.
     *
     * Hanya menghapus unique index yang dibuat di up().
     */
    public function down(): void
    {
        Schema::table('tagihan', function (Blueprint $table) {
            $table->dropUnique(self::NAMA_INDEX);
        });
    }
};
