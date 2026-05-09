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
        Schema::create('pensiuns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eselonId')->references('id')->on('eselons')->onDelete('cascade');
            $table->string('esselon');
            $table->string('golongan');
            $table->date('tanggal_pensiun');
            $table->string('sk_pensiun');
            $table->string('keterangan');
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pensiuns');
    }
};
