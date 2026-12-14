<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Pengaturan;
use App\Models\Rumah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $keluarga = Keluarga::with(['rumah', 'pretest', 'posttest', 'kunjungan', 'materiDibaca'])
            ->orderBy('kode')
            ->get();

        $totalKk = $keluarga->count();
        $jumlahRumah = Rumah::count();
        $jumlahJiwa = (int) $keluarga->sum('jumlah_anggota');
        $jumlahMateri = count(config('pilah.materi'));

        $sudahPre = $keluarga->filter(fn ($k) => $k->pretest)->count();
        $sudahPost = $keluarga->filter(fn ($k) => $k->posttest)->count();
        $teredukasi = $keluarga->filter(fn ($k) => $k->sudahTeredukasi())->count();
        $pahamPre = $keluarga->filter(fn ($k) => $k->pretest?->sudahPaham())->count();
        $sudahMainGame = $keluarga->filter(fn ($k) => ($k->main_game_count ?? 0) > 0);
        $rataSkorGame = $sudahMainGame->count() > 0 ? round($sudahMainGame->avg('skor_game'), 1) : 0;

        $persenTeredukasi = $totalKk ? round($teredukasi / $totalKk * 100, 1) : 0;

        // Rekap per RT (RT 01 - RT 09)
        $rekapRt = collect(config('pilah.daftar_rt'))->map(function (string $rt) use ($keluarga) {
            $wargaRt = $keluarga->filter(fn ($k) => str_pad((string) ($k->rumah?->rt ?? ''), 2, '0', STR_PAD_LEFT) === $rt);
            $kk = $wargaRt->count();
            $edu = $wargaRt->filter(fn ($k) => $k->sudahTeredukasi())->count();
            $pre = $wargaRt->filter(fn ($k) => $k->pretest)->count();

            return [
                'rt' => $rt,
                'kk' => $kk,
                'teredukasi' => $edu,
                'pretest' => $pre,
                'persen' => $kk ? round($edu / $kk * 100) : 0,
            ];
        });

        $perluPendampingan = $keluarga
            ->filter(fn ($k) => ! $k->pretest || ! $k->sudahTeredukasi())
            ->take(10);

        return view('admin.dashboard', [
            'totalKk' => $totalKk,
            'jumlahRumah' => $jumlahRumah,
            'jumlahJiwa' => $jumlahJiwa,
            'jumlahMateri' => $jumlahMateri,
            'sudahPre' => $sudahPre,
            'sudahPost' => $sudahPost,
            'teredukasi' => $teredukasi,
            'pahamPre' => $pahamPre,
            'jumlahMainGame' => $sudahMainGame->count(),
            'rataSkorGame' => $rataSkorGame,
            'persenTeredukasi' => $persenTeredukasi,
            'rekapRt' => $rekapRt,
            'perluPendampingan' => $perluPendampingan,
            'posttestDibuka' => Pengaturan::posttestDibuka(),
        ]);
    }

    public function posttest(Request $request)
    {
        Pengaturan::simpan('posttest_dibuka', $request->boolean('buka') ? '1' : '0');

        return back()->with('berhasil', $request->boolean('buka') ? 'Kuesioner akhir (Post-test) dibuka untuk warga.' : 'Kuesioner akhir (Post-test) ditutup.');
    }
}
