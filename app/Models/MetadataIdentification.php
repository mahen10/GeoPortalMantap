<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetadataIdentification extends Model
{
    protected $fillable = [
        'metadata_record_id',
        'title',
        'abstract',
        'purpose',
        'topic_category',
        'publication_date',
        'revision_date',
        'scale'
    ];

    public function record()
    {
        return $this->belongsTo(MetadataRecord::class,'metadata_record_id');
    }
}