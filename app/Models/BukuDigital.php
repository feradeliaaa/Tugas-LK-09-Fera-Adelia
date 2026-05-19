<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuDigital extends Model
{
    protected $table = 'buku_digital';

    protected $fillable = [
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'deskripsi',
        'cover_buku'
    ];
}