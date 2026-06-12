<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->string('lokasi_penjemputan')->nullable()->after('catatan');
        $table->bigInteger('biaya_tambahan')->default(0)->after('lokasi_penjemputan');
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['lokasi_penjemputan', 'biaya_tambahan']);
    });
}
};
