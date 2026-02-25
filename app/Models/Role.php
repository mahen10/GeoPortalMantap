<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // Masukkan kolom baru ke dalam array fillable agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'name',
        'guard_name',
        'is_global_access', // Kolom baru Anda
    ];

    // Anda juga bisa menambahkan casting jika ingin nilainya otomatis jadi boolean
    protected $casts = [
        'is_global_access' => 'boolean',
    ];
}