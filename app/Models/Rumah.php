<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rumah extends Model
{
    protected $table = 'rumah';

    protected $fillable = ['rt', 'nomor_rumah', 'alamat', 'catatan'];

    public function getLabelRtAttribute(): string
    {
        return 'RT '.str_pad((string) ($this->rt ?: '01'), 2, '0', STR_PAD_LEFT);
    }

    public function keluarga(): HasMany
    {
        return $this->hasMany(Keluarga::class)->orderBy('kode');
    }
}
