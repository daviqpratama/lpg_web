<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pangkalan extends Model
{
    use HasFactory;

    protected $table = 'pangkalans';

    protected $fillable = [
        'nama_pangkalan',
        'pemilik',
        'alamat',
        'no_telp',
        'status',
    ];
}