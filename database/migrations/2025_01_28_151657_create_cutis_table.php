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
        Schema::create('cutis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eselonId')->references('id')->on('eselons')->onDelete('cascade');
            $table->string('golongan');
            $table->string('jenis_cuti');
            $table->date('tanggal_mulai_cuti');
            $table->date('tanggal_selesai_cuti');
            $table->integer('jumlah_cuti')->default(0)->nullable();
            $table->integer('sisa_cuti')->default(12)->nullable();
            $table->string('no_persetujuan_cuti');
            $table->date('tanggal_surat_persetujuan');
            $table->string('sk_cuti');
            $table->string('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cutis');
    }
};
