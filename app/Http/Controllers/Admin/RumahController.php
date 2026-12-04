<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rumah;
use Illuminate\Http\Request;

class RumahController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $rumah = Rumah::with(['keluarga.pretest', 'keluarga.laporanTerakhir', 'keluarga.kunjungan', 'keluarga.materiDibaca'])
            ->when($cari, fn ($q) => $q->where(fn ($q) => $q
                ->where('nomor_rumah', 'like', "%$cari%")
                ->orWhere('alamat', 'like', "%$cari%")
                ->orWhereHas('keluarga', fn ($k) => $k->where('nama_kk', 'like', "%$cari%")->orWhere('kode', 'like', "%$cari%"))))
            ->orderByRaw('CAST(nomor_rumah AS UNSIGNED), nomor_rumah')
            ->get();

        return view('admin.rumah.index', compact('rumah', 'cari'));
    }

    public function create()
    {
        $w = config('pilah.wilayah');

        return view('admin.rumah.form', [
            'rumah' => new Rumah(['alamat' => "RT {$w['rt']}/RW {$w['rw']}, Kel. {$w['kelurahan']}"]),
        ]);
    }

    public function store(Request $request)
    {
        $rumah = Rumah::create($this->validasi($request));

        return redirect()->route('admin.keluarga.create', ['rumah' => $rumah->id])
            ->with('berhasil', "Rumah no. {$rumah->nomor_rumah} tersimpan. Sekarang tambahkan KK yang tinggal di rumah ini.");
    }

    public function edit(Rumah $rumah)
    {
        return view('admin.rumah.form', compact('rumah'));
    }

    public function update(Request $request, Rumah $rumah)
    {
        $rumah->update($this->validasi($request));

        return redirect()->route('admin.rumah.index')->with('berhasil', 'Data rumah diperbarui.');
    }

    public function destroy(Rumah $rumah)
    {
        $rumah->delete();

        return redirect()->route('admin.rumah.index')->with('berhasil', 'Rumah dan semua datanya dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
