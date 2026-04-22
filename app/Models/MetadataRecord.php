<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MetadataRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'data_spasial_id',
        'file_identifier',
        'language',
        'hierarchy_level',
        'metadata_standard_name',
        'metadata_standard_version',
        'version_number',
        'is_current',
        'completeness',
    ];

    protected $casts = [
        'is_current'   => 'boolean',
        'completeness' => 'integer',
    ];

    public function dataSpasial()
    {
        return $this->belongsTo(DataSpasial::class);
    }

    // Foreign key eksplisit: metadata_record_id
    public function identification()
    {
        return $this->hasOne(MetadataIdentification::class, 'metadata_record_id');
    }

    public function contacts()
    {
        return $this->hasMany(MetadataContact::class, 'metadata_record_id');
    }

    public function quality()
    {
        return $this->hasOne(MetadataQuality::class, 'metadata_record_id');
    }

    public function distribution()
    {
        return $this->hasOne(MetadataDistribution::class, 'metadata_record_id');
    }
}