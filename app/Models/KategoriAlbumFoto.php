<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriAlbumFoto extends Model
{
    use HasFactory;

    protected $table = 'kategori_album_foto';

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];
}