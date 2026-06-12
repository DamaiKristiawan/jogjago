<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    protected $table = 'paket_wisata';

    protected $fillable = [
        'nama', 'slug', 'deskripsi', 'durasi',
        'foto', 'destinasi', 'termasuk', 'is_active'
    ];

    protected $casts = [
        'destinasi' => 'array',
        'termasuk'  => 'array',
        'is_active' => 'boolean',
    ];

    public function hargaPaket()
    {
        return $this->hasMany(HargaPaket::class, 'paket_wisata_id')
                    ->orderBy('jumlah_orang');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'paket_wisata_id');
    }

    public function getHargaMulaiAttribute()
    {
        return $this->hargaPaket->min('harga_per_orang');
    }
}