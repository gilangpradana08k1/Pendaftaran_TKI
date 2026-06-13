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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string("nama")->nullable(false);
            $table->bigInteger("nik")->nullable(false);
            $table->string("nomor")->nullable(true);
            $table->string("alamat")->nullable(false);
            $table->string("ttl")->nullable(false);
            $table->integer("umur")->nullable(false);
            $table->enum('tujuan_negara', ['taiwan', 'dominika'])->nullable(false);
            $table->date('tanggal_daftar')->nullable(false);
            $table->char('kk', 1)->default('0');
            $table->char('ktp', 1)->default('0');
            $table->char('akte', 1)->default('0');
            $table->char('kartu_nikah', 1)->default('0');
            $table->char('ijazah', 1)->default('0');
            $table->char('surat_kesehatan', 1)->default('0');
            $table->char('bpjs', 1)->default('0');
            $table->char('surat_ijin_keluarga', 1)->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
