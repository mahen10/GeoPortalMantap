<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlbumFoto extends Model
{
    use HasFactory;

    protected $table = 'album_foto';
    protected $fillable = ['kategori_id', 'judul', 'gambar', 'deskripsi'];

    // Relasi ke Kategori Album Foto
    public function kategori()
    {
        return $this->belongsTo(KategoriAlbumFoto::class, 'kategori_id');
    }
}