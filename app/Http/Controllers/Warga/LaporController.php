<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Support\SimpanLaporan;
use Illuminate\Http\Request;

class LaporController extends Controller
{
    public function form(Request $request)
    {
        $keluarga = $request->attributes->get('keluarga');
        $tanggal = $request->date('tanggal') ?? today();
        $laporan = $keluarga->laporan()->whereDate('tanggal', $tanggal)->first();

        return view('warga.lapor', [
            'laporan' => $laporan,
            'tanggal' => $tanggal,
            'aksi' => route('warga.lapor'),
            'kembali' => route('warga.beranda'),
        ]);
    }

    public function simpan(Request $request)
    {
        $keluarga = $request->attributes->get('keluarga');
        $laporan = SimpanLaporan::simpan($request, $keluarga, 'warga');

        return redirect()->route('warga.beranda')->with('berhasil', 'Laporan '.$laporan->tanggal->translatedFormat('l, j F').' sudah terkirim. Terima kasih.');
    }

    public function riwayat(Request $request)
    {
        $keluarga = $request->attributes->get('keluarga');

        return view('warga.riwayat', [
            'laporan' => $keluarga->laporan()->paginate(20),
        ]);
    }
}
