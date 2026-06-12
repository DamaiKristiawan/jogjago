<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique(); // JJ-20250603-0001
            $table->foreignId('paket_wisata_id')->constrained('paket_wisata')->onDelete('cascade');
            $table->string('nama');
            $table->string('no_hp');
            $table->string('email');
            $table->date('tanggal_wisata');
            $table->integer('jumlah_orang');
            $table->bigInteger('total_harga');
            $table->text('catatan')->nullable();
            $table->string('bukti_pembayaran')->nullable(); // path file
            $table->enum('status', ['pending', 'verifikasi', 'confirmed', 'cancelled', 'done'])
                  ->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};