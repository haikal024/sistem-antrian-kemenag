<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $table = 'antrian';

    protected $fillable = [
        'layanan_kode',
        'nomor',
        'tanggal',
        'status',
        'loket'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE MASTER LAYANAN
    |--------------------------------------------------------------------------
    */

    public function layanan()
    {
        return $this->belongsTo(
            \App\Models\MasterLayanan::class,
            'layanan_kode', // foreign key di tabel antrian
            'kode'          // primary key di master_layanan
        );
    }
}
