<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaPaket extends Model
{
    protected $table = 'harga_paket';

    protected $fillable = [
        'paket_wisata_id',
        'jumlah_orang',
        'harga_per_orang'
    ];

    public function paketWisata()
    {
        return $this->belongsTo(PaketWisata::class, 'paket_wisata_id');
    }
}