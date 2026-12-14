<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Rumah;
use Illuminate\Http\Request;

class KeluargaController extends Controller
{
    public function show(Keluarga $keluarga)
    {
        $keluarga->load(['rumah', 'pretest', 'posttest', 'kunjungan', 'materiDibaca']);

        return view('admin.keluarga.show', [
            'k' => $keluarga,
        ]);
    }

    public function edit(Keluarga $keluarga)
    {
        return view('admin.keluarga.form', [
            'keluarga' => $keluarga,
            'daftarRumah' => Rumah::orderBy('rt')->orderByRaw('CAST(nomor_rumah AS UNSIGNED), nomor_rumah')->get(),
        ]);
    }

    public function update(Request $request, Keluarga $keluarga)
    {
        $keluarga->update($this->validasi($request));

        return redirect()->route('admin.keluarga.show', $keluarga)->with('berhasil', 'Data keluarga diperbarui.');
    }

    public function destroy(Keluarga $keluarga)
    {
        $keluarga->delete();

        return redirect()->route('admin.rumah.index')->with('berhasil', "Data {$keluarga->nama_kk} dihapus.");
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
            'rumah_id.required' => 'Pilih rumah tempat keluarga ini tinggal.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
        ]);

        $data['nama_kk'] = preg_replace('/\s+/', ' ', trim($data['nama_kk']));

        return $data;
    }
}
