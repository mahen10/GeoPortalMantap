<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Style extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'styles';
    
    protected $fillable = [
        'uuid', 'data_spasial_id', 'name', 'format', 'definition', 
        'pushed_to_geoserver', 'push_response', 'created_by'
    ];

    protected $casts = [
        'pushed_to_geoserver' => 'boolean',
        'push_response' => 'array',
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id')->withDefault(); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
}