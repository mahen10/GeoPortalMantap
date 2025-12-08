<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KugiTema extends Model
{
    use HasFactory;
    protected $table = 'kugi_tema';
    protected $fillable = ['nama', 'kode'];

    public function subtemas(): HasMany { return $this->hasMany(KugiSubtema::class, 'kugi_tema_id'); }
    public function dataSpasials(): HasMany { return $this->hasMany(DataSpasial::class, 'kugi_tema_id'); }
}