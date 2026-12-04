<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriDibaca extends Model
{
    protected $table = 'materi_dibaca';

    protected $fillable = ['keluarga_id', 'materi'];
}
