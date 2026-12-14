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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')
                ->constrained('tagihan')
                ->cascadeOnDelete();
            $table->string('kode_pembayaran', 50)->unique();
            $table->string('metode_pembayaran', 30);
            $table->unsignedBigInteger('jumlah_bayar');
            $table->dateTime('tanggal_pembayaran')->nullable();
            $table->string('status', 30)->default('menunggu_verifikasi')->index();
            $table->string('nomor_referensi', 100)->nullable();
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['tagihan_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
