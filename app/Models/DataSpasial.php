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
        'kugi_tema_id', 'kugi_subtema_id', 'kugi_unsur_id',
        'is_published', 'status_verifikasi', 'status_validasi', 'status_publish',
        'source_uuid', 'temporal_extent',
        'workspace', 'datastore', 'layer_name',
        'created_by', 'updated_by', 'published_at','opd_id',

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

    // ================= RELASI =================
    public function producer(): BelongsTo { return $this->belongsTo(User::class, 'producer_id')->withDefault(); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
    public function updatedBy(): BelongsTo { return $this->belongsTo(User::class, 'updated_by')->withDefault(); }

    public function files(): HasMany { return $this->hasMany(SpatialFile::class, 'data_spasial_id'); }
    public function history(): HasMany { return $this->hasMany(DataSpasialHistory::class, 'data_spasial_id'); }
    public function metadata(): HasOne { return $this->hasOne(Metadata::class, 'data_spasial_id'); }

        public function scopeByOpdAccess($query)
    {
        $user = auth()->user();

        if ($user->hasGlobalAccess()) {
            return $query;
        }

        return $query->where('opd_id', $user->opd_id);
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

        public function metadataRecords()
    {
        return $this->hasMany(MetadataRecord::class);
    }

    public function currentMetadata()
    {
        return $this->hasOne(MetadataRecord::class)
            ->where('is_current', true);
    }
    // ================= ACCESSOR WMS =================
    public function getQualifiedLayerNameAttribute(): ?string
    {
        return $this->workspace && $this->layer_name
            ? "{$this->workspace}:{$this->layer_name}"
            : null;
    }
}
