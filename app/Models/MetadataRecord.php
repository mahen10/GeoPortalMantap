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
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];

    public function dataSpasial()
    {
        return $this->belongsTo(DataSpasial::class);
    }

    public function identification()
    {
        return $this->hasOne(MetadataIdentification::class);
    }

    public function contacts()
    {
        return $this->hasMany(MetadataContact::class);
    }

    public function quality()
    {
        return $this->hasOne(MetadataQuality::class);
    }

    public function distribution()
    {
        return $this->hasOne(MetadataDistribution::class);
    }
}