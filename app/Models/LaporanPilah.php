<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanPilah extends Model
{
    protected $table = 'laporan_pilah';

    protected $fillable = ['keluarga_id', 'tanggal', 'status_pilah', 'organik_kg', 'anorganik_kg', 'residu_kg', 'cara_ukur', 'foto', 'catatan', 'dicatat_oleh', 'sudah_input_lldikti'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'organik_kg' => 'float',
            'anorganik_kg' => 'float',
            'residu_kg' => 'float',
            'sudah_input_lldikti' => 'boolean',
        ];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function getTotalKgAttribute(): float
    {
        return round($this->organik_kg + $this->anorganik_kg + $this->residu_kg, 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return config('pilah.status_pilah')[$this->status_pilah] ?? $this->status_pilah;
    }
}
