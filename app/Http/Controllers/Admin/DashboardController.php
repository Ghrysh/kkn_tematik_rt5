<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\LaporanPilah;
use App\Models\Pengaturan;
use App\Models\Rumah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $keluarga = Keluarga::with(['rumah', 'pretest', 'posttest', 'laporanTerakhir', 'kunjungan', 'materiDibaca'])
            ->orderBy('kode')->get();

        $totalKk = $keluarga->count();
        $jumlahRumah = Rumah::count();
        $jumlahJiwa = (int) $keluarga->sum('jumlah_anggota');

        $sudahPre = $keluarga->filter(fn ($k) => $k->pretest)->count();
        $sudahPost = $keluarga->filter(fn ($k) => $k->posttest)->count();
        $teredukasi = $keluarga->filter(fn ($k) => $k->sudahTeredukasi())->count();
        $pahamPre = $keluarga->filter(fn ($k) => $k->pretest?->sudahPaham())->count();

        $statusPilah = $keluarga->map(fn ($k) => $k->statusPilahTerkini());
        $memilah = $statusPilah->filter(fn ($s) => $s === 'ya')->count();
        $sebagian = $statusPilah->filter(fn ($s) => $s === 'sebagian')->count();
        $aktifLapor = $statusPilah->filter()->count();

        // Ketaatan pemilahan (rumus Modul Pendampingan Pelaporan), dihitung per KK.
        $ketaatan = $totalKk ? round($memilah / $totalKk * 100, 1) : 0;

        $mulai = today()->subDays(6);
        $timbulan = LaporanPilah::where('tanggal', '>=', $mulai)
            ->selectRaw('COALESCE(SUM(organik_kg),0) organik, COALESCE(SUM(anorganik_kg),0) anorganik, COALESCE(SUM(residu_kg),0) residu, COUNT(*) jumlah')
            ->first();

        $perHari = LaporanPilah::where('tanggal', '>=', $mulai)
            ->selectRaw('tanggal, SUM(organik_kg) organik, SUM(anorganik_kg) anorganik, SUM(residu_kg) residu, COUNT(*) jumlah')
            ->groupBy('tanggal')->orderBy('tanggal')->get()->keyBy(fn ($r) => $r->tanggal->toDateString());

        $hari = collect(range(6, 0))->map(function ($i) use ($perHari) {
            $t = today()->subDays($i);
            $r = $perHari->get($t->toDateString());

            return [
                'tanggal' => $t,
                'organik' => (float) ($r->organik ?? 0),
                'anorganik' => (float) ($r->anorganik ?? 0),
                'residu' => (float) ($r->residu ?? 0),
                'jumlah' => (int) ($r->jumlah ?? 0),
            ];
        });

        $belumInputLldikti = LaporanPilah::where('sudah_input_lldikti', false)->count();

        $perluDikunjungi = $keluarga->filter(fn ($k) => ! $k->pretest || $k->statusPilahTerkini() === null || $k->statusPilahTerkini() === 'tidak')
            ->sortBy(fn ($k) => $k->laporanTerakhir?->tanggal?->timestamp ?? 0)
            ->take(10);

        return view('admin.dashboard', compact(
            'keluarga', 'totalKk', 'jumlahRumah', 'jumlahJiwa', 'sudahPre', 'sudahPost', 'teredukasi', 'pahamPre',
            'memilah', 'sebagian', 'aktifLapor', 'ketaatan', 'timbulan', 'hari', 'belumInputLldikti', 'perluDikunjungi',
        ) + ['posttestDibuka' => Pengaturan::posttestDibuka()]);
    }

    public function posttest(Request $request)
    {
        Pengaturan::simpan('posttest_dibuka', $request->boolean('buka') ? '1' : '0');

        return back()->with('berhasil', $request->boolean('buka') ? 'Kuesioner akhir dibuka untuk warga.' : 'Kuesioner akhir ditutup.');
    }
}
