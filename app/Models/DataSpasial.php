<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataSpasial extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'data_spasials';

    protected $fillable = [
        'uuid', 'title', 'description', 'producer_id', 'type', 'spatial_format',
        'storage_path', 'file_size', 'geom_type', 'srs', 'bbox',
        'kugi_tema_id', 'kugi_subtema_id', 'kugi_unsur_id', // Tambahan KUGI
        'is_published', 'status_verifikasi', 'status_validasi', 'status_publish',
        'source_uuid', 'temporal_extent',
        'workspace', 'datastore', 'layer_name',
        'created_by', 'updated_by', 'published_at',
    ];

    protected $casts = [
        'bbox'              => 'array',
        'temporal_extent'   => 'array',
        'is_published'      => 'boolean',
        'status_verifikasi' => 'integer',
        'status_validasi'   => 'integer',
        'status_publish'    => 'integer',
        'published_at'      => 'datetime',
    ];

    // --- RELASI USER & KUGI ---
    public function producer(): BelongsTo { return $this->belongsTo(User::class, 'producer_id')->withDefault(); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
    public function updatedBy(): BelongsTo { return $this->belongsTo(User::class, 'updated_by')->withDefault(); }
    
    public function kugiTema(): BelongsTo { return $this->belongsTo(KugiTema::class, 'kugi_tema_id')->withDefault(); }
    public function kugiSubtema(): BelongsTo { return $this->belongsTo(KugiSubtema::class, 'kugi_subtema_id')->withDefault(); }
    public function kugiUnsur(): BelongsTo { return $this->belongsTo(KugiUnsur::class, 'kugi_unsur_id')->withDefault(); }

    // --- RELASI KE KOMPONEN INTI & WORKFLOW ---
    public function files(): HasMany { return $this->hasMany(SpatialFile::class, 'data_spasial_id'); }
    public function history(): HasMany { return $this->hasMany(DataSpasialHistory::class, 'data_spasial_id'); }
    public function metadata(): HasOne { return $this->hasOne(Metadata::class, 'data_spasial_id'); }
    public function versions(): HasMany { return $this->hasMany(DataVersion::class, 'data_spasial_id'); }
    
    // --- RELASI PROPERTI SPESIFIK ---
    public function rasterProperties(): HasOne { return $this->hasOne(RasterProperty::class, 'data_spasial_id'); }
    public function tileProperties(): HasOne { return $this->hasOne(TileProperty::class, 'data_spasial_id'); }
    public function lidarProperties(): HasOne { return $this->hasOne(LidarProperty::class, 'data_spasial_id'); }
    public function satelliteBands(): HasMany { return $this->hasMany(SatelliteBand::class, 'data_spasial_id'); }

    // --- RELASI LAYANAN & LOG ---
    public function geoserverLayers(): HasMany { return $this->hasMany(GeoserverLayer::class, 'data_spasial_id'); }
    public function geoserverLogs(): HasMany { return $this->hasMany(GeoserverLog::class, 'data_spasial_id'); }
    public function layerStats(): HasOne { return $this->hasOne(LayerStat::class, 'data_spasial_id'); }
    public function usageLogs(): HasMany { return $this->hasMany(DataUsageLog::class, 'data_spasial_id'); }
    public function styles(): HasMany { return $this->hasMany(Style::class, 'data_spasial_id'); } // Style bisa null

    // --- ACCESSOR ---
    public function getQualifiedLayerNameAttribute(): ?string
    {
        return $this->workspace && $this->layer_name ? "{$this->workspace}:{$this->layer_name}" : null;
    }
}