<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\MateriDibaca;
use Illuminate\Http\Request;

class BelajarController extends Controller
{
    public function index(Request $request)
    {
        $keluarga = $request->attributes->get('keluarga');

        return view('warga.belajar', [
            'materi' => config('pilah.materi'),
            'dibaca' => $keluarga->materiDibaca()->pluck('materi')->all(),
        ]);
    }

    public function show(Request $request, string $materi)
    {
        $daftar = config('pilah.materi');
        abort_unless(isset($daftar[$materi]), 404);

        $keluarga = $request->attributes->get('keluarga');
        $slugs = array_keys($daftar);
        $i = array_search($materi, $slugs, true);

        return view('warga.materi.'.$materi, [
            'slug' => $materi,
            'judul' => $daftar[$materi],
            'urutan' => $i + 1,
            'total' => count($slugs),
            'berikut' => $slugs[$i + 1] ?? null,
            'sudahPaham' => $keluarga->materiDibaca()->where('materi', $materi)->exists(),
        ]);
    }

    public function paham(Request $request, string $materi)
    {
        $daftar = config('pilah.materi');
        abort_unless(isset($daftar[$materi]), 404);

        $keluarga = $request->attributes->get('keluarga');
        MateriDibaca::firstOrCreate(['keluarga_id' => $keluarga->id, 'materi' => $materi]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'materi' => $materi]);
        }

        $slugs = array_keys($daftar);
        $berikut = $slugs[array_search($materi, $slugs, true) + 1] ?? null;

        return $berikut
            ? redirect()->route('warga.belajar.materi', $berikut)
            : redirect()->route('warga.belajar')->with('berhasil', 'Semua materi sudah selesai. Terima kasih sudah belajar.');
    }
}
