<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterNik extends Model
{
    use HasFactory;

    protected $table = 'master_niks';
    
    protected $fillable = [
        'nik',
        'nama_pelanggan',
        'role',
        'kuota_bulanan',
        'status_subsidi'
    ];
}