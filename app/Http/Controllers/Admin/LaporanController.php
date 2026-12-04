<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\LaporanPilah;
use App\Support\SimpanLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->date('dari') ?? today()->subDays(6);
        $sampai = $request->date('sampai') ?? today();
        $lldikti = $request->query('lldikti');

        $laporan = LaporanPilah::with('keluarga.rumah')
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->when($lldikti === 'belum', fn ($q) => $q->where('sudah_input_lldikti', false))
            ->when($lldikti === 'sudah', fn ($q) => $q->where('sudah_input_lldikti', true))
            ->orderByDesc('tanggal')
            ->orderBy(Keluarga::select('kode')->whereColumn('keluarga.id', 'laporan_pilah.keluarga_id'))
            ->paginate(50)->withQueryString();

        return view('admin.laporan', compact('laporan', 'dari', 'sampai', 'lldikti'));
    }

    public function form(Request $request, Keluarga $keluarga)
    {
        $tanggal = $request->date('tanggal') ?? today();

        return view('admin.keluarga.lapor', [
            'k' => $keluarga,
            'laporan' => $keluarga->laporan()->whereDate('tanggal', $tanggal)->first(),
            'tanggal' => $tanggal,
            'aksi' => route('admin.keluarga.lapor', $keluarga),
            'kembali' => route('admin.keluarga.show', $keluarga),
        ]);
    }

    public function simpan(Request $request, Keluarga $keluarga)
    {
        SimpanLaporan::simpan($request, $keluarga, 'mahasiswa');

        return redirect()->route('admin.keluarga.show', $keluarga)->with('berhasil', 'Laporan sampah tersimpan.');
    }

    public function lldikti(LaporanPilah $laporan)
    {
        $laporan->update(['sudah_input_lldikti' => ! $laporan->sudah_input_lldikti]);

        return back();
    }

    public function destroy(LaporanPilah $laporan)
    {
        if ($laporan->foto) {
            Storage::disk('public')->delete($laporan->foto);
        }
        $laporan->delete();

        return back()->with('berhasil', 'Laporan dihapus.');
    }
}
