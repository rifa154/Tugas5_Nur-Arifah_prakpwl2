<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'tahun',
        'penerbit',
        'kota',
        'kode_rak',
        'cover'
    ];
}