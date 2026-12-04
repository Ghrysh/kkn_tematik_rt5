<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Support\SimpanKuesioner;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    public function form(Request $request, string $jenis)
    {
        $keluarga = $request->attributes->get('keluarga');
        if ($jenis === 'post' && ! Pengaturan::posttestDibuka()) {
            return redirect()->route('warga.beranda')->with('pesan', 'Kuesioner akhir belum dibuka.');
        }

        $isian = $keluarga->kuesioner()->where('jenis', $jenis)->first();

        return view('warga.kuesioner', [
            'jenis' => $jenis,
            'isian' => $isian,
            'aksi' => route('warga.kuesioner', $jenis),
            'kembali' => route('warga.beranda'),
        ]);
    }

    public function simpan(Request $request, string $jenis)
    {
        $keluarga = $request->attributes->get('keluarga');
        if ($jenis === 'post' && ! Pengaturan::posttestDibuka()) {
            abort(403);
        }

        SimpanKuesioner::simpan($request, $keluarga, $jenis, 'warga');

        return redirect()->route('warga.beranda')->with('berhasil', 'Terima kasih, jawaban kuesioner sudah tersimpan.');
    }
}
