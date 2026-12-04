<?php

namespace App\Support;

use App\Models\Keluarga;
use App\Models\LaporanPilah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SimpanLaporan
{
    public const JENIS = ['organik', 'anorganik', 'residu'];

    public static function simpan(Request $request, Keluarga $keluarga, string $oleh): LaporanPilah
    {
        $wadah = array_keys(config('pilah.wadah'));
        $isi = array_keys(config('pilah.isi_wadah'));

        $rules = [
            'tanggal' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.now()->subDays(30)->toDateString()],
            'status_pilah' => ['required', Rule::in(array_keys(config('pilah.status_pilah')))],
            'cara_ukur' => ['required', Rule::in(['timbang', 'perkiraan'])],
            'foto' => ['nullable', 'image', 'max:6144'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
        foreach (self::JENIS as $j) {
            $rules["{$j}_kg"] = ['nullable', 'numeric', 'min:0', 'max:100'];
            $rules["{$j}_wadah"] = ['nullable', Rule::in(array_merge(['kosong'], $wadah))];
            $rules["{$j}_isi"] = ['nullable', Rule::in($isi)];
            $rules["{$j}_jumlah"] = ['nullable', 'integer', 'min:1', 'max:10'];
        }

        $data = $request->validate($rules, [
            'status_pilah.required' => 'Pilih apakah sampah hari ini sudah dipilah.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'tanggal.after_or_equal' => 'Laporan hanya bisa untuk 30 hari terakhir.',
            'foto.image' => 'File harus berupa foto.',
            'foto.max' => 'Ukuran foto maksimal 6 MB.',
        ]);

        $berat = [];
        foreach (self::JENIS as $j) {
            $berat[$j] = $data['cara_ukur'] === 'timbang'
                ? (float) ($data["{$j}_kg"] ?? 0)
                : self::perkiraan($j, $data["{$j}_wadah"] ?? 'kosong', $data["{$j}_isi"] ?? '1', (int) ($data["{$j}_jumlah"] ?? 1));
        }

        $laporan = LaporanPilah::firstOrNew([
            'keluarga_id' => $keluarga->id,
            'tanggal' => $data['tanggal'],
        ]);

        if ($request->hasFile('foto')) {
            if ($laporan->foto) {
                Storage::disk('public')->delete($laporan->foto);
            }
            $laporan->foto = $request->file('foto')->store('laporan', 'public');
        }

        $laporan->fill([
            'status_pilah' => $data['status_pilah'],
            'organik_kg' => $berat['organik'],
            'anorganik_kg' => $berat['anorganik'],
            'residu_kg' => $berat['residu'],
            'cara_ukur' => $data['cara_ukur'],
            'catatan' => $data['catatan'] ?? null,
            'dicatat_oleh' => $oleh,
        ]);
        if ($laporan->isDirty()) {
            $laporan->sudah_input_lldikti = false;
        }
        $laporan->save();

        return $laporan;
    }

    /** Organik memakai kolom "normal", anorganik & residu memakai "kering". */
    public static function perkiraan(string $jenis, string $wadah, string $isi, int $jumlah): float
    {
        $w = config("pilah.wadah.$wadah");
        if (! $w) {
            return 0.0;
        }
        $per = $jenis === 'organik' ? $w['normal'] : $w['kering'];

        return round($per * (float) $isi * max(1, $jumlah), 2);
    }
}
