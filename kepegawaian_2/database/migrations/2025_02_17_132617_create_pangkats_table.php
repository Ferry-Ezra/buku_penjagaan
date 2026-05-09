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
        Schema::create('pangkats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eselonId')->references('id')->on('eselons')->onDelete('cascade');
            $table->string('golongan_lama');
            $table->date('tmt_lama');
            $table->integer('gaji_pokok_lama');
            $table->integer('masa_kerja_thn_lama');
            $table->integer('masa_kerja_bln_lama');
            $table->string('jabatan_lama');
            $table->string('unit_kerja_lama');
            $table->string('no_surat_usulan');
            $table->date('tanggal_surat_usulan');
            $table->date('tanggal_surat_realisasi');
            $table->string('no_surat_realisasi'); 
            $table->date('tmt_realisasi');
            $table->string('golongan_realisasi');
            $table->integer('gaji_pokok_realisasi');
            $table->integer('masa_kerja_thn_realisasi');
            $table->integer('masa_kerja_bln_realisasi');
            $table->string('jabatan_realisasi');
            $table->string('unit_kerja_realisasi');
            $table->string('pejabat');
            $table->string('sk_pangkat');
            $table->string('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pangkats');
    }
};
