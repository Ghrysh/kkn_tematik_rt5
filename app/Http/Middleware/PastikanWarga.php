<?php

namespace App\Http\Middleware;

use App\Models\Keluarga;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class PastikanWarga
{
    public function handle(Request $request, Closure $next): Response
    {
        $keluarga = Keluarga::with('rumah')->find($request->session()->get('keluarga_id'));

        if (! $keluarga) {
            $request->session()->forget('keluarga_id');

            return redirect()->route('masuk')->with('pesan', 'Silakan masuk dulu.');
        }

        $request->attributes->set('keluarga', $keluarga);
        View::share('keluarga', $keluarga);

        return $next($request);
    }
}
