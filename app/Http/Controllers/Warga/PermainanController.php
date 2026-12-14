<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PermainanController extends Controller
{
    public function index(Request $request)
    {
        $keluarga = $request->attributes->get('keluarga');

        return view('warga.permainan', [
            'soal' => config('pilah.permainan'),
            'skorTerbaik' => (int) ($keluarga->skor_game ?? 0),
            'jumlahMain' => (int) ($keluarga->main_game_count ?? 0),
        ]);
    }

    public function simpanSkor(Request $request)
    {
        $data = $request->validate([
            'skor' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $keluarga = $request->attributes->get('keluarga');
        $skorBaru = (int) $data['skor'];
        $skorTerbaik = max((int) ($keluarga->skor_game ?? 0), $skorBaru);

        $keluarga->forceFill([
            'skor_game' => $skorTerbaik,
            'main_game_count' => (int) ($keluarga->main_game_count ?? 0) + 1,
        ])->save();

        return response()->json([
            'ok' => true,
            'skor' => $skorBaru,
            'skor_terbaik' => $skorTerbaik,
            'jumlah_main' => $keluarga->main_game_count,
        ]);
    }
}
