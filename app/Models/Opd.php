<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    use HasFactory;

    protected $fillable = [
        'province_id',
        'nama_opd',
        'is_active',
        'parent_id',
        'effective_start',
        'effective_end'
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Opd::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Opd::class, 'parent_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function dataSpasials(): HasMany
    {
        return $this->hasMany(DataSpasial::class);
    }
}

