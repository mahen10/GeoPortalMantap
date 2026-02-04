<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KatalogData extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'katalog_data';

    protected $fillable = [
        'data_spasial_id', 'metadata_id', 'ogc_service_id', 'uuid', 
        'title', 'description', 'publisher', 'tags', 'spatial_representation',
        'coordinate_system', 'spatial_extent', 'temporal_extent', 
        'layer_name', 'workspace', 'store_name', 'service_type', 
        'is_searchable', 'status_publish', 'created_by', 'published_at'
    ];

    protected $casts = [
        'tags' => 'array',
        'spatial_extent' => 'array',
        'temporal_extent' => 'array',
        'is_searchable' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Relasi Kritis
    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
    public function metadata(): BelongsTo { return $this->belongsTo(Metadata::class, 'metadata_id'); }
    public function ogcService(): BelongsTo { return $this->belongsTo(OgcService::class, 'ogc_service_id')->withDefault(); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
}