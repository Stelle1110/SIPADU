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
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('nama_file', 255)->nullable()->after('bukti_pembayaran');
            $table->unsignedBigInteger('ukuran_file')->nullable()->after('nama_file');
            $table->string('tipe_file', 100)->nullable()->after('ukuran_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['nama_file', 'ukuran_file', 'tipe_file']);
        });
    }
};