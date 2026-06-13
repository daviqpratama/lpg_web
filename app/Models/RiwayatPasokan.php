<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPasokan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pangkalan', 'jumlah_pasok', 'minggu_ke', 'bulan_ke', 'tahun'
    ];
}