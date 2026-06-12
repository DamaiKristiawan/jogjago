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
    Schema::create('packages', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Paket (Contoh: VIP Prambanan Heritage)
        $table->integer('capacity'); // Jumlah berapa orang (Contoh: 4)
        $table->decimal('price', 12, 2); // Harga Paket (Contoh: 1500000.00)
        $table->text('includes'); // Sudah include layanan apa saja (Disimpan dalam format teks/list)
        $table->string('image')->nullable(); // Lokasi file foto paket travel
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
