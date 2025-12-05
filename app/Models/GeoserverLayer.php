<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeoserverLayer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'geoserver_layers';

    protected $fillable = [
        'data_spasial_id',
    'workspace',
    'datastore',
    'layer_name',

    'uuid',                 // WAJIB DITAMBAHKAN (Dari Job)
    'service_type',         // WAJIB DITAMBAHKAN (Dari Job)
    'geoserver_endpoint',   // WAJIB DITAMBAHKAN (Dari Job)
    'published_at',         // WAJIB DITAMBAHKAN (Dari Job)

    // Kolom yang sudah ada
    'publish_response',
    'is_published',
    'created_by',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'publish_response' => 'array',
        // Jika Anda menggunakan casts untuk kolom di atas, pastikan hanya tipe datanya yang ada di sini
        // Misalnya, hapus 'data_spasial_id', 'workspace', dll., dari casts jika bukan tipe kustom.
    ];

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }
}