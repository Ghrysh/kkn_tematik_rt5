<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rumah extends Model
{
    protected $table = 'rumah';

    protected $fillable = ['nomor_rumah', 'alamat', 'catatan'];

    public function keluarga(): HasMany
    {
        return $this->hasMany(Keluarga::class)->orderBy('kode');
    }
}
