<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetadataDistribution extends Model
{
    protected $fillable = [
        'metadata_record_id',
        'distribution_format',
        'transfer_options',
        'license',
        'access_constraints'
    ];

    public function record()
    {
        return $this->belongsTo(MetadataRecord::class,'metadata_record_id');
    }
}