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
        Schema::create('mutasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eselonId')->references('id')->on('eselons')->onDelete('cascade');
            $table->string('golongan');
            $table->string('jabatan');
            $table->string('gaji_pokok');
            $table->string('tempat_tugas');
            $table->string('pejabat')->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->string('no_sk')->nullable();
            $table->date('tmt')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('sk_mutasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasis');
    }
};
