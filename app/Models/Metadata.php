<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Metadata extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'metadata';

    protected $casts = [
        'tags' => 'array',
        'spatial_extent' => 'array',
        'temporal_extent' => 'array',
        'data_quality' => 'array',
    ];

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withDefault();
    }

    // Relasi ke Katalog (Model yang merujuk ke Metadata)
    public function katalogData(): HasOne
    {
        return $this->hasOne(KatalogData::class, 'metadata_id');
    }
}