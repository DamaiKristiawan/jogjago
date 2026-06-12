<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'kode_booking',
        'paket_wisata_id',
        'nama',
        'no_hp',
        'email',
        'tanggal_wisata',
        'jumlah_orang',
        'total_harga',
        'catatan',
        'bukti_pembayaran',
        'status',
        'alasan_penolakan'
    ];

    protected $casts = [
        'tanggal_wisata' => 'date',
    ];

    public function paketWisata()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_wisata_id');
    }

    public function getBuktiPembayaranUrlAttribute()
    {
        return $this->bukti_pembayaran
            ? asset('storage/' . $this->bukti_pembayaran)
            : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu Pembayaran',
            'verifikasi' => 'Menunggu Verifikasi',
            'confirmed'  => 'Dikonfirmasi',
            'cancelled'  => 'Dibatalkan',
            'done'       => 'Selesai',
            default      => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'yellow',
            'verifikasi' => 'blue',
            'confirmed'  => 'green',
            'cancelled'  => 'red',
            'done'       => 'gray',
            default      => 'gray',
        };
    }

    public static function generateKode(): string
    {
        $date  = now()->format('Ymd');
        $count = self::whereDate('created_at', today())->count() + 1;
        return 'JJ-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}