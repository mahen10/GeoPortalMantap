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
        'uuid', 'data_spasial_id', 'workspace', 'datastore', 'store_type', 
        'layer_name', 'service_type', 'geoserver_endpoint', 'publish_response', 
        'is_published', 'published_at', 'created_by'
    ];

    protected $casts = [
        'publish_response' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
}