<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpatialData extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'data_spasial'; // sesuai migration Anda

    protected $fillable = [
        'uuid',
        'title',
        'description',
        'producer_id',
        'file_path',
        'geom_type',
        'epsg',
        'status_verifikasi',
        'status_validasi',
        'status_publish',
        'created_by',
        'updated_by',
        'published_at'
    ];

    // relasi ke user (producer)
    public function producer()
    {
        return $this->belongsTo(\App\Models\User::class, 'producer_id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
}
