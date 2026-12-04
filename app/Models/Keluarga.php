<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Keluarga extends Model
{
    protected $table = 'keluarga';

    protected $fillable = ['rumah_id', 'kode', 'nama_kk', 'jumlah_anggota', 'no_hp', 'pin', 'login_token', 'catatan', 'terakhir_masuk'];

    protected $hidden = ['pin', 'login_token'];

    protected function casts(): array
    {
        return [
            'pin' => 'encrypted',
            'terakhir_masuk' => 'datetime',
            'jumlah_anggota' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Keluarga $k) {
            $k->kode ??= static::kodeBerikutnya();
            $k->pin ??= static::pinBaru();
            $k->login_token ??= Str::random(40);
        });
    }

    public static function kodeBerikutnya(): string
    {
        $rt = config('pilah.wilayah.rt');
        $prefix = "RT{$rt}-";
        $last = static::where('kode', 'like', $prefix.'%')->orderByDesc('kode')->value('kode');
        $n = $last ? ((int) Str::after($last, $prefix)) + 1 : 1;

        return $prefix.str_pad((string) $n, 3, '0', STR_PAD_LEFT);
    }

    public static function pinBaru(): string
    {
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    public function rumah(): BelongsTo
    {
        return $this->belongsTo(Rumah::class);
    }

    public function kuesioner(): HasMany
    {
        return $this->hasMany(Kuesioner::class);
    }

    public function pretest(): HasOne
    {
        return $this->hasOne(Kuesioner::class)->where('jenis', 'pre');
    }

    public function posttest(): HasOne
    {
        return $this->hasOne(Kuesioner::class)->where('jenis', 'post');
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(LaporanPilah::class)->orderByDesc('tanggal');
    }

    public function laporanTerakhir(): HasOne
    {
        return $this->hasOne(LaporanPilah::class)->latestOfMany('tanggal');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class)->orderByDesc('tanggal')->orderByDesc('id');
    }

    public function materiDibaca(): HasMany
    {
        return $this->hasMany(MateriDibaca::class);
    }

    /** Alamat lengkap persis seperti yang harus diketik di aplikasi LLDIKTI. */
    public function getAlamatAttribute(): string
    {
        return $this->rumah?->alamat ?? '';
    }

    /** Teredukasi = sudah dikunjungi untuk edukasi, atau sudah membaca semua materi. */
    public function sudahTeredukasi(): bool
    {
        $edukasi = $this->relationLoaded('kunjungan')
            ? $this->kunjungan->contains('jenis', 'edukasi')
            : $this->kunjungan()->where('jenis', 'edukasi')->exists();

        return $edukasi || $this->jumlahMateriDibaca() >= count(config('pilah.materi'));
    }

    public function jumlahMateriDibaca(): int
    {
        return $this->relationLoaded('materiDibaca')
            ? $this->materiDibaca->count()
            : $this->materiDibaca()->count();
    }

    /** Status pilah dari laporan dalam N hari terakhir. null = tidak ada laporan. */
    public function statusPilahTerkini(): ?string
    {
        $l = $this->laporanTerakhir;
        if (! $l || $l->tanggal->lt(now()->subDays(config('pilah.hari_aktif'))->startOfDay())) {
            return null;
        }

        return $l->status_pilah;
    }

    public function linkMasuk(): string
    {
        return route('masuk.token', $this->login_token);
    }

    public function linkWhatsapp(string $pesan): ?string
    {
        if (! $this->no_hp) {
            return null;
        }
        $hp = preg_replace('/\D/', '', $this->no_hp);
        if (str_starts_with($hp, '0')) {
            $hp = '62'.substr($hp, 1);
        }

        return 'https://wa.me/'.$hp.'?text='.rawurlencode($pesan);
    }
}
