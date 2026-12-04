<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function store(Request $request, Keluarga $keluarga)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'jenis' => ['required', Rule::in(array_keys(config('pilah.jenis_kunjungan')))],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $keluarga->kunjungan()->create($data);

        return back()->with('berhasil', 'Kunjungan dicatat.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return back()->with('berhasil', 'Catatan kunjungan dihapus.');
    }
}
