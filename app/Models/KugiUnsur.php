<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KugiUnsur extends Model
{
    use HasFactory;
    protected $table = 'kugi_unsur';
    protected $fillable = ['kugi_subtema_id', 'nama', 'kode', 'tipe_data', 'atribut_standar'];

    protected $casts = [
        'atribut_standar' => 'array',
    ];

    public function subtema(): BelongsTo { return $this->belongsTo(KugiSubtema::class, 'kugi_subtema_id'); }
    public function dataSpasials(): HasMany { return $this->hasMany(DataSpasial::class, 'kugi_unsur_id'); }
}