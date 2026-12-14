<?php

namespace App\Http\Middleware;

use App\Models\Keluarga;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class PastikanWarga
{
    public const COOKIE_TOKEN = 'pilah_warga_token';

    public function handle(Request $request, Closure $next): Response
    {
        $keluarga = null;

        if ($id = $request->session()->get('keluarga_id')) {
            $keluarga = Keluarga::with('rumah')->find($id);
        }

        // Jika sesi habis (browser ditutup lama), otomatis pulihkan dari cookie permanen perangkat
        if (! $keluarga && ($token = $request->cookie(self::COOKIE_TOKEN))) {
            $keluarga = Keluarga::with('rumah')->where('login_token', $token)->first();
            if ($keluarga) {
                $request->session()->put('keluarga_id', $keluarga->id);
                $keluarga->forceFill(['terakhir_masuk' => now()])->saveQuietly();
                Cookie::queue(Cookie::forever(self::COOKIE_TOKEN, $keluarga->login_token));
            } else {
                Cookie::queue(Cookie::forget(self::COOKIE_TOKEN));
            }
        }

        if (! $keluarga) {
            $request->session()->forget('keluarga_id');

            return redirect()->route('masuk');
        }

        $request->attributes->set('keluarga', $keluarga);
        View::share('keluarga', $keluarga);

        return $next($request);
    }
}
