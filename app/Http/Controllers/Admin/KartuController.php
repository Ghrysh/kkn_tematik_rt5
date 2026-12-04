<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class KartuController extends Controller
{
    public function satu(Keluarga $keluarga)
    {
        $keluarga->load('rumah');

        return view('admin.kartu', ['daftar' => collect([$keluarga]), 'qr' => $this->qr(collect([$keluarga]))]);
    }

    public function semua()
    {
        $daftar = Keluarga::with('rumah')->orderBy('kode')->get();

        return view('admin.kartu', ['daftar' => $daftar, 'qr' => $this->qr($daftar)]);
    }

    private function qr($daftar): array
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(180, 1), new SvgImageBackEnd));

        return $daftar->mapWithKeys(fn ($k) => [$k->id => $writer->writeString($k->linkMasuk())])->all();
    }
}
