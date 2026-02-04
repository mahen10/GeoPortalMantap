<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataVersion extends Model
{
    use HasFactory;
    
    protected $table = 'data_versions';
    public $timestamps = false; // Karena hanya menggunakan created_at

    protected $fillable = [
        'data_spasial_id', 'version_tag', 'change_log', 'created_by', 'created_at'
    ];

    public function dataSpasial(): BelongsTo { return $this->belongsTo(DataSpasial::class, 'data_spasial_id'); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by')->withDefault(); }
}