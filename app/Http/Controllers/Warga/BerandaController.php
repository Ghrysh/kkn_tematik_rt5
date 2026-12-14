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
        $keluarga->load(['pretest', 'posttest', 'materiDibaca', 'rumah']);

        $daftarMateri = config('pilah.materi');
        $dibaca = $keluarga->materiDibaca->pluck('materi')->all();
        $materiBerikut = collect(array_keys($daftarMateri))->first(fn ($slug) => ! in_array($slug, $dibaca, true));

        return view('warga.beranda', [
            'posttestDibuka' => Pengaturan::posttestDibuka(),
            'daftarMateri' => $daftarMateri,
            'dibaca' => $dibaca,
            'jumlahMateri' => count($daftarMateri),
            'materiBerikut' => $materiBerikut,
            'totalSoalGame' => count(config('pilah.permainan')),
        ]);
    }
}
