<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpatialFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'spatial_files';

    protected $fillable = [
        'data_spasial_id', 'filename', 'extension', 'file_role', 'path',
        'size', 'mime_type', 'checksum', 'properties', 'uploaded_by'
    ];

    protected $casts = [
        'properties' => 'array',
        'size' => 'integer',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
    public function uploadedBy(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by')->withDefault(); }
}