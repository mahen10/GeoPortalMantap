<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetadataQuality extends Model
{
    protected $fillable = [
        'metadata_record_id',
        'lineage',
        'accuracy_horizontal',
        'accuracy_vertical',
        'completeness',
        'logical_consistency'
    ];

    public function record()
    {
        return $this->belongsTo(MetadataRecord::class,'metadata_record_id');
    }
}