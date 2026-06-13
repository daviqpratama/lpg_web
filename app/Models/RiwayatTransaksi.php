<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatTransaksi extends Model
{
    use HasFactory;

    protected $table = 'riwayat_transaksis';

    protected $fillable = [
        'nama_pangkalan', 
        'nik',
        'nama_pelanggan',
        'jumlah_beli',
        'harga_satuan',
        'total_bayar'
    ];
}