<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Rumah;
use Illuminate\Http\Request;

class MasukController extends Controller
{
    public function form(Request $request)
    {
        if ($request->session()->has('keluarga_id')) {
            return redirect()->route('warga.beranda');
        }

        return view('warga.masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20'],
            'pin' => ['required', 'string', 'max:10'],
        ], [
            'kode.required' => 'Kode rumah wajib diisi.',
            'pin.required' => 'PIN wajib diisi.',
        ]);

        $kode = $this->rapikanKode($data['kode']);
        $keluarga = Keluarga::where('kode', $kode)->first();

        if (! $keluarga || ! hash_equals((string) $keluarga->pin, trim($data['pin']))) {
            return back()->withInput($request->only('kode'))
                ->withErrors(['pin' => 'Kode rumah atau PIN tidak cocok. Periksa lagi kartu dari mahasiswa KKN.']);
        }

        return $this->login($request, $keluarga);
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
            'nama_kk' => ['required', 'string', 'max:255'],
            'jumlah_anggota' => ['required', 'integer', 'min:1', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ], [
            'nomor_rumah.required' => 'Nomor rumah wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'nama_kk.required' => 'Nama kepala keluarga wajib diisi.',
            'jumlah_anggota.required' => 'Jumlah anggota keluarga wajib diisi.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
        ]);

        $nomorRumah = trim($data['nomor_rumah']);
        $namaKk = preg_replace('/\s+/', ' ', trim($data['nama_kk']));

        $rumah = Rumah::firstOrCreate(
            ['nomor_rumah' => $nomorRumah],
            ['alamat' => trim($data['alamat'])],
        );

        $keluarga = Keluarga::create([
            'rumah_id' => $rumah->id,
            'nama_kk' => $namaKk,
            'jumlah_anggota' => $data['jumlah_anggota'],
            'no_hp' => $data['no_hp'] ?? null,
        ]);

        return $this->login($request, $keluarga)
            ->with('berhasil', "Pendaftaran berhasil. Catat kode rumah Anda: {$keluarga->kode} dan PIN: {$keluarga->pin} untuk masuk berikutnya.");
    }

    public function token(Request $request, string $token)
    {
        $keluarga = Keluarga::where('login_token', $token)->first();

        if (! $keluarga) {
            return redirect()->route('masuk')
                ->withErrors(['kode' => 'Tautan QR ini sudah tidak berlaku. Masuk dengan kode rumah dan PIN.']);
        }

        return $this->login($request, $keluarga);
    }

    public function keluar(Request $request)
    {
        $request->session()->forget('keluarga_id');
        $request->session()->regenerateToken();

        return redirect()->route('masuk');
    }

    private function login(Request $request, Keluarga $keluarga)
    {
        $request->session()->regenerate();
        $request->session()->put('keluarga_id', $keluarga->id);
        $keluarga->forceFill(['terakhir_masuk' => now()])->save();

        return redirect()->route('warga.beranda');
    }

    /** "rt05 1", "RT05-001", "1" → "RT05-001" */
    private function rapikanKode(string $kode): string
    {
        $rt = config('pilah.wilayah.rt');
        $angka = preg_replace('/\D/', '', preg_replace('/^\s*rt\s*0*'.(int) $rt.'\D*/i', '', $kode));

        return $angka === '' ? strtoupper(trim($kode)) : "RT{$rt}-".str_pad(ltrim($angka, '0') ?: '0', 3, '0', STR_PAD_LEFT);
    }
}
