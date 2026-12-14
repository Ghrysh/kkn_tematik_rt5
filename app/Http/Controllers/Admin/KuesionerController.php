<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Kuesioner;
use App\Support\SimpanKuesioner;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    public function form(Keluarga $keluarga, string $jenis)
    {
        return view('admin.keluarga.kuesioner', [
            'k' => $keluarga,
            'jenis' => $jenis,
            'isian' => $keluarga->kuesioner()->where('jenis', $jenis)->first(),
            'aksi' => route('admin.keluarga.kuesioner', [$keluarga, $jenis]),
            'kembali' => route('admin.keluarga.show', $keluarga),
        ]);
    }

    public function simpan(Request $request, Keluarga $keluarga, string $jenis)
    {
        SimpanKuesioner::simpan($request, $keluarga, $jenis, 'mahasiswa');

        return redirect()->route('admin.keluarga.show', $keluarga)->with('berhasil', 'Kuesioner tersimpan.');
    }

    public function rekap()
    {
        $semua = Kuesioner::with('keluarga.rumah')->get()->groupBy('jenis');
        $pre = $semua->get('pre', collect());
        $post = $semua->get('post', collect());

        $rata = fn ($daftar, $no) => $daftar->isEmpty() ? null
            : round($daftar->avg(fn ($k) => $k->nilai($no)), 2);

        $rataBagian = function ($daftar, $kode) {
            $nilai = $daftar->map(fn ($k) => $k->skorBagian()[$kode])->filter(fn ($v) => $v !== null);

            return $nilai->isEmpty() ? null : round($nilai->avg(), 2);
        };

        $bagian = collect(config('pilah.bagian'))->map(fn ($b, $kode) => [
            'judul' => $b['judul'],
            'terbalik' => $b['terbalik'] ?? false,
            'pre' => $rataBagian($pre, $kode),
            'post' => $rataBagian($post, $kode),
            'soal' => collect($b['soal'])->map(fn ($teks, $no) => [
                'teks' => $teks,
                'pre' => $rata($pre, $no),
                'post' => $rata($post, $no),
            ]),
        ]);

        $rataTotalPre = $pre->isEmpty() ? null : round($pre->map(fn ($k) => $k->skorTotal())->filter()->avg(), 2);
        $rataTotalPost = $post->isEmpty() ? null : round($post->map(fn ($k) => $k->skorTotal())->filter()->avg(), 2);

        $terbuka = $pre->concat($post)
            ->filter(fn ($k) => $k->jawaban_fasilitas || $k->jawaban_harapan)
            ->sortBy(fn ($k) => [$k->keluarga->rumah->rt ?? '99', $k->keluarga->nama_kk]);

        return view('admin.kuesioner', [
            'bagian' => $bagian,
            'jumlahPre' => $pre->count(),
            'jumlahPost' => $post->count(),
            'rataTotalPre' => $rataTotalPre,
            'rataTotalPost' => $rataTotalPost,
            'terbuka' => $terbuka,
        ]);
    }
}
