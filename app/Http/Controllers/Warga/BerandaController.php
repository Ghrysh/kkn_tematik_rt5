<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        $keluarga = $request->attributes->get('keluarga');
        $keluarga->load(['pretest', 'posttest', 'materiDibaca']);

        $laporanHariIni = $keluarga->laporan()->whereDate('tanggal', today())->first();
        $laporanTerbaru = $keluarga->laporan()->limit(7)->get();

        $peta7Hari = $keluarga->laporan()
            ->where('tanggal', '>=', today()->subDays(6)->toDateString())
            ->get()
            ->keyBy(fn ($l) => $l->tanggal->toDateString());

        $jejak7Hari = collect(range(6, 0))->map(function ($i) use ($peta7Hari) {
            $t = today()->subDays($i);
            $lap = $peta7Hari->get($t->toDateString());

            return [
                'tanggal' => $t,
                'hari' => $t->translatedFormat('D'),
                'angka' => $t->format('j'),
                'hariIni' => $i === 0,
                'lapor' => $lap !== null,
                'pilah' => $lap?->status_pilah === 'ya',
            ];
        });

        $totalTerpilahKg = (float) $keluarga->laporan()
            ->whereIn('status_pilah', ['ya', 'sebagian'])
            ->selectRaw('COALESCE(SUM(organik_kg + anorganik_kg), 0) as total')
            ->value('total');

        return view('warga.beranda', [
            'laporanHariIni' => $laporanHariIni,
            'laporanTerbaru' => $laporanTerbaru,
            'hariLapor7' => $peta7Hari->count(),
            'jejak7Hari' => $jejak7Hari,
            'totalTerpilahKg' => $totalTerpilahKg,
            'posttestDibuka' => Pengaturan::posttestDibuka(),
            'jumlahMateri' => count(config('pilah.materi')),
        ]);
    }
}
