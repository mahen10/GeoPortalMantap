<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataVersion extends Model
{
    use HasFactory;

    protected $table = 'data_versions';
    public $timestamps = false; // Karena created_at di-handle manual

    public function dataSpasial(): BelongsTo
    {
        return $this->belongsTo(DataSpasial::class, 'data_spasial_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withDefault();
    }
}