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
        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')
                ->constrained('pendaftaran')
                ->cascadeOnDelete();
            $table->string('jenis_berkas', 50);
            $table->string('nama_file', 255);
            $table->string('path_file', 255);
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->string('tipe_file', 100)->nullable();
            $table->string('status_verifikasi', 30)->default('menunggu')->index();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'jenis_berkas']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
