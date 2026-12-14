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
        Schema::table('verifikasi_pembayaran', function (Blueprint $table) {
            $table->unique('pembayaran_id', 'verifikasi_pembayaran_pembayaran_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('verifikasi_pembayaran', function (Blueprint $table) {
            $table->dropUnique('verifikasi_pembayaran_pembayaran_id_unique');
        });
    }
};