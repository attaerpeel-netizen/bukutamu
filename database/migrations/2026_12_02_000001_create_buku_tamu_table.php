<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 150);
            $table->string('instansi', 150);
            $table->string('nomor_hp', 30);
            $table->text('keperluan');
            $table->string('bertemu_dengan', 150);
            $table->date('tanggal_kunjungan');
            $table->time('waktu_kunjungan');
            $table->timestamps();

            $table->index('tanggal_kunjungan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_tamu');
    }
};
