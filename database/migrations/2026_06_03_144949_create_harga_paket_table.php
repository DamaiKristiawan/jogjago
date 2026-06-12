<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_paket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_wisata_id')->constrained('paket_wisata')->onDelete('cascade');
            $table->integer('jumlah_orang');
            $table->bigInteger('harga_per_orang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_paket');
    }
};