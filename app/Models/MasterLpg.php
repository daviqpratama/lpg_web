<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLpg extends Model
{
    use HasFactory;

    protected $table = 'master_lpgs';

    protected $fillable = [
        'nama_pangkalan', 'nama_produk', 'stok_gudang', 
        'kuota_bulanan', 'harga_beli', 'harga_jual'
    ];
}