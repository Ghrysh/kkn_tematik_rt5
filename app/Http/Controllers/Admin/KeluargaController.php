<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Rumah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KeluargaController extends Controller
{
    public function create(Request $request)
    {
        return view('admin.keluarga.form', [
            'keluarga' => new Keluarga(['rumah_id' => $request->integer('rumah') ?: null, 'jumlah_anggota' => 1]),
            'daftarRumah' => Rumah::orderByRaw('CAST(nomor_rumah AS UNSIGNED), nomor_rumah')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $keluarga = Keluarga::create($this->validasi($request));

        return redirect()->route('admin.keluarga.show', $keluarga)
            ->with('berhasil', "KK {$keluarga->nama_kk} tersimpan dengan kode {$keluarga->kode}.");
    }

    public function show(Keluarga $keluarga)
    {
        $keluarga->load(['rumah', 'pretest', 'posttest', 'kunjungan', 'materiDibaca']);

        return view('admin.keluarga.show', [
            'k' => $keluarga,
            'laporan' => $keluarga->laporan()->limit(30)->get(),
        ]);
    }

    public function edit(Keluarga $keluarga)
    {
        return view('admin.keluarga.form', [
            'keluarga' => $keluarga,
            'daftarRumah' => Rumah::orderByRaw('CAST(nomor_rumah AS UNSIGNED), nomor_rumah')->get(),
        ]);
    }

    public function update(Request $request, Keluarga $keluarga)
    {
        $keluarga->update($this->validasi($request));

        return redirect()->route('admin.keluarga.show', $keluarga)->with('berhasil', 'Data KK diperbarui.');
    }

    public function destroy(Keluarga $keluarga)
    {
        $keluarga->delete();

        return redirect()->route('admin.rumah.index')->with('berhasil', "KK {$keluarga->nama_kk} dihapus.");
    }

    public function resetPin(Keluarga $keluarga)
    {
        $keluarga->update(['pin' => Keluarga::pinBaru(), 'login_token' => Str::random(40)]);

        return back()->with('berhasil', 'PIN dan tautan QR baru dibuat. Cetak ulang kartunya, kartu lama tidak berlaku.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'rumah_id' => ['required', 'exists:rumah,id'],
            'nama_kk' => ['required', 'string', 'max:255'],
            'jumlah_anggota' => ['required', 'integer', 'min:1', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'rumah_id.required' => 'Pilih rumah tempat KK ini tinggal.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
        ]);

        // Spasi ganda dirapikan agar nama sama persis setiap diinput ke aplikasi LLDIKTI.
        $data['nama_kk'] = preg_replace('/\s+/', ' ', trim($data['nama_kk']));

        return $data;
    }
}
