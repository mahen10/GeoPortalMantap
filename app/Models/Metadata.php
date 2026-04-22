<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Metadata extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'metadata';

    protected $fillable = [
        'uuid', 'data_spasial_id', 'metadata_raw', 'metadata_format',
        'publisher', 'tags', 'spatial_representation', 'coordinate_system',
        'data_quality', 'lineage', 'license', 'access_constraints',
        'version', 'status', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'tags' => 'array',
        'data_quality' => 'array',
        'version' => 'integer',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
    public function updatedBy(): BelongsTo { return $this->belongsTo(User::class, 'updated_by')->withDefault(); }
}