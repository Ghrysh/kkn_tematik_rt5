<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Rumah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RumahController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $rt = trim((string) $request->query('rt'));
        $daftarRt = config('pilah.daftar_rt');
        if ($rt !== '' && ! in_array($rt, $daftarRt, true)) {
            $rt = '';
        }

        $warga = Keluarga::with(['rumah', 'pretest', 'posttest', 'kunjungan', 'materiDibaca'])
            ->when($rt !== '', fn ($q) => $q->whereHas('rumah', fn ($r) => $r->where('rt', $rt)))
            ->when($cari, fn ($q) => $q->where(fn ($q) => $q
                ->where('nama_kk', 'like', "%$cari%")
                ->orWhere('kode', 'like', "%$cari%")
                ->orWhereHas('rumah', fn ($r) => $r
                    ->where('nomor_rumah', 'like', "%$cari%")
                    ->orWhere('alamat', 'like', "%$cari%"))))
            ->get()
            ->sortBy(fn ($k) => [
                str_pad((string) ($k->rumah?->rt ?? '99'), 2, '0', STR_PAD_LEFT),
                (int) preg_replace('/\D/', '', (string) ($k->rumah?->nomor_rumah ?? '0')),
                $k->nama_kk,
            ])
            ->values();

        return view('admin.rumah.index', [
            'warga' => $warga,
            'cari' => $cari,
            'rt' => $rt,
            'daftarRt' => $daftarRt,
            'totalKk' => $warga->count(),
            'totalJiwa' => (int) $warga->sum('jumlah_anggota'),
            'totalTeredukasi' => $warga->filter(fn ($k) => $k->sudahTeredukasi())->count(),
        ]);
    }

    public function edit(Rumah $rumah)
    {
        return view('admin.rumah.form', [
            'rumah' => $rumah,
            'daftarRt' => config('pilah.daftar_rt'),
        ]);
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
            'rt' => ['required', 'string', Rule::in(config('pilah.daftar_rt'))],
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
