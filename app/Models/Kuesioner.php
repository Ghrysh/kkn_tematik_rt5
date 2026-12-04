<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kuesioner extends Model
{
    protected $table = 'kuesioner';

    protected $fillable = ['keluarga_id', 'jenis', 'nama_responden', 'usia', 'pendidikan', 'pekerjaan', 'jawaban', 'jawaban_fasilitas', 'jawaban_harapan', 'diisi_oleh'];

    protected function casts(): array
    {
        return ['jawaban' => 'array'];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function nilai(int $no): ?int
    {
        $v = $this->jawaban[$no] ?? $this->jawaban[(string) $no] ?? null;

        return $v === null ? null : (int) $v;
    }

    /** Rata-rata skor (1-5) per bagian, mis. ['A' => 4.25, ...]. */
    public function skorBagian(): array
    {
        $hasil = [];
        foreach (config('pilah.bagian') as $kode => $bagian) {
            $nilai = array_filter(array_map(fn ($no) => $this->nilai($no), array_keys($bagian['soal'])));
            $hasil[$kode] = $nilai ? round(array_sum($nilai) / count($nilai), 2) : null;
        }

        return $hasil;
    }

    /** Rata-rata bagian A-F (pengetahuan, sikap, perilaku, partisipasi, keberlanjutan). */
    public function skorTotal(): ?float
    {
        $skor = array_intersect_key($this->skorBagian(), array_flip(config('pilah.bagian_skor')));
        $skor = array_filter($skor, fn ($v) => $v !== null);

        return $skor ? round(array_sum($skor) / count($skor), 2) : null;
    }

    /** Paham = rata-rata pengetahuan (A) dan perilaku pilah (C) mencapai ambang. */
    public function sudahPaham(): bool
    {
        $s = $this->skorBagian();
        if ($s['A'] === null || $s['C'] === null) {
            return false;
        }

        return (($s['A'] + $s['C']) / 2) >= config('pilah.ambang_paham');
    }
}
