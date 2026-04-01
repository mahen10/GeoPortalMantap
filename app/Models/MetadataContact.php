<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetadataContact extends Model
{
    protected $fillable = [
        'metadata_record_id',
        'organization',
        'individual_name',
        'position_name',
        'email',
        'phone',
        'role'
    ];

    public function record()
    {
        return $this->belongsTo(MetadataRecord::class,'metadata_record_id');
    }
}