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
        Schema::create('gajis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eselonId')->references('id')->on('eselons')->onDelete('cascade');
            $table->string('golongan_lama');
            $table->date('tmt_lama');
            $table->integer('gaji_pokok_lama');
            $table->integer('masa_kerja_thn_lama');
            $table->integer('masa_kerja_bln_lama');
            $table->string('jabatan_lama');
            $table->string('unit_kerja_lama');
            $table->date('tanggal_diusulkan');
            $table->string('no_surat_diusulkan');
            $table->date('tanggal_surat_kgb');
            $table->string('no_surat_kgb');
            $table->date('tmt_kgb');
            $table->string('golongan_baru');
            $table->integer('gaji_pokok_baru');
            $table->integer('masa_kerja_thn_baru');
            $table->integer('masa_kerja_bln_baru');
            $table->string('jabatan_baru');
            $table->string('sk_gaji');
            $table->string('unit_kerja_baru');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gajis');
    }
};
