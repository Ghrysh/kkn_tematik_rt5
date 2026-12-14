<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Http\Middleware\PastikanWarga;
use App\Models\Keluarga;
use App\Models\Rumah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;

class MasukController extends Controller
{
    public function form(Request $request)
    {
        if ($request->session()->has('keluarga_id')) {
            if (Keluarga::whereKey($request->session()->get('keluarga_id'))->exists()) {
                return redirect()->route('warga.beranda');
            }
            $request->session()->forget('keluarga_id');
        }

        // Otomatis masuk jika perangkat sudah pernah mendaftar (cookie permanen)
        if ($token = $request->cookie(PastikanWarga::COOKIE_TOKEN)) {
            $keluarga = Keluarga::where('login_token', $token)->first();
            if ($keluarga) {
                return $this->login($request, $keluarga);
            }
            Cookie::queue(Cookie::forget(PastikanWarga::COOKIE_TOKEN));
        }

        return view('warga.masuk', [
            'daftarRt' => config('pilah.daftar_rt'),
        ]);
    }

    public function daftar(Request $request)
    {
        $daftarRt = config('pilah.daftar_rt');

        $data = $request->validate([
            'rt' => ['required', 'string', Rule::in($daftarRt)],
            'nomor_rumah' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
            'nama_kk' => ['required', 'string', 'max:255'],
            'jumlah_anggota' => ['required', 'integer', 'min:1', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ], [
            'rt.required' => 'Pilih RT tempat tinggal Anda terlebih dahulu.',
            'rt.in' => 'Pilihan RT tidak valid.',
            'nomor_rumah.required' => 'Nomor rumah wajib diisi.',
            'alamat.required' => 'Alamat atau nama gang wajib diisi.',
            'nama_kk.required' => 'Nama kepala keluarga / warga wajib diisi.',
            'jumlah_anggota.required' => 'Jumlah anggota keluarga wajib diisi.',
            'no_hp.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);

        $rt = $data['rt'];
        $nomorRumah = trim($data['nomor_rumah']);
        $namaKk = preg_replace('/\s+/', ' ', trim($data['nama_kk']));

        $rumah = Rumah::firstOrCreate(
            ['rt' => $rt, 'nomor_rumah' => $nomorRumah],
            ['alamat' => trim($data['alamat'])],
        );

        $keluarga = Keluarga::create([
            'rumah_id' => $rumah->id,
            'nama_kk' => $namaKk,
            'jumlah_anggota' => $data['jumlah_anggota'],
            'no_hp' => ! empty($data['no_hp']) ? trim($data['no_hp']) : null,
        ]);

        return $this->login($request, $keluarga)
            ->with('berhasil', "Selamat datang, {$keluarga->nama_kk}!");
    }

    public function token(Request $request, string $token)
    {
        $keluarga = Keluarga::where('login_token', $token)->first();

        if (! $keluarga) {
            return redirect()->route('masuk');
        }

        return $this->login($request, $keluarga);
    }

    public function keluar(Request $request)
    {
        $request->session()->forget('keluarga_id');
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget(PastikanWarga::COOKIE_TOKEN));

        return redirect()->route('masuk')->with('clear_device_token', true);
    }

    private function login(Request $request, Keluarga $keluarga)
    {
        $request->session()->regenerate();
        $request->session()->put('keluarga_id', $keluarga->id);
        $keluarga->forceFill(['terakhir_masuk' => now()])->save();

        // Simpan cookie 5 tahun agar warga tetap login selamanya di perangkat ini
        Cookie::queue(Cookie::forever(PastikanWarga::COOKIE_TOKEN, $keluarga->login_token));

        return redirect()->route('warga.beranda');
    }
}
