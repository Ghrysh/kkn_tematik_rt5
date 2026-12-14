<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Kuesioner;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EksporController extends Controller
{
    public function unduh(string $jenis): StreamedResponse
    {
        [$header, $baris] = match ($jenis) {
            'keluarga' => $this->keluarga(),
            'kuesioner' => $this->kuesioner(),
        };

        $nama = 'rw'.config('pilah.wilayah.rw')."-{$jenis}-".now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($header, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header, ';');
            foreach ($baris as $b) {
                fputcsv($out, $b, ';');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function keluarga(): array
    {
        $totalMateri = count(config('pilah.materi'));
        $data = Keluarga::with(['rumah', 'pretest', 'posttest', 'kunjungan', 'materiDibaca'])
            ->get()
            ->sortBy(fn ($k) => [$k->rumah->rt ?? '00', $k->kode]);

        return [
            ['Kode', 'RT', 'No. rumah', 'Nama kepala keluarga', 'Jumlah anggota', 'Alamat rumah', 'No. HP', 'Materi selesai', 'Skor game', 'Teredukasi', 'Pre-test', 'Skor pre', 'Post-test', 'Skor post', 'Terakhir aktif'],
            $data->map(fn ($k) => [
                $k->kode,
                $k->rumah->label_rt,
                $k->rumah->nomor_rumah,
                $k->nama_kk,
                $k->jumlah_anggota,
                $k->alamat,
                $k->no_hp,
                $k->jumlahMateriDibaca().'/'.$totalMateri,
                $k->skor_game ?? 0,
                $k->sudahTeredukasi() ? 'Ya' : 'Belum',
                $k->pretest ? 'Sudah' : 'Belum',
                $this->angka($k->pretest?->skorTotal()),
                $k->posttest ? 'Sudah' : 'Belum',
                $this->angka($k->posttest?->skorTotal()),
                $k->terakhir_masuk?->format('Y-m-d H:i'),
            ]),
        ];
    }

    private function kuesioner(): array
    {
        $soal = collect(config('pilah.bagian'))->flatMap(fn ($b) => array_keys($b['soal']))->all();
        $data = Kuesioner::with('keluarga.rumah')->get()->sortBy(fn ($k) => [$k->keluarga->rumah->rt ?? '00', $k->keluarga->kode, $k->jenis]);

        return [
            array_merge(
                ['Kode', 'RT', 'Jenis', 'Nama responden', 'Alamat', 'Usia', 'Pendidikan', 'Pekerjaan', 'Jumlah anggota keluarga'],
                array_map(fn ($n) => "P$n", $soal),
                array_map(fn ($b) => "Rata-rata $b", array_keys(config('pilah.bagian'))),
                ['Fasilitas yang dibutuhkan', 'Harapan', 'Diisi oleh', 'Tanggal isi']
            ),
            $data->map(fn ($k) => array_merge(
                [
                    $k->keluarga->kode,
                    $k->keluarga->rumah->label_rt,
                    $k->jenis === 'pre' ? 'Pre-test' : 'Post-test',
                    $k->nama_responden,
                    $k->keluarga->alamat,
                    $k->usia,
                    $k->pendidikan,
                    $k->pekerjaan,
                    $k->keluarga->jumlah_anggota,
                ],
                array_map(fn ($n) => $k->nilai($n), $soal),
                array_map(fn ($v) => $this->angka($v), array_values($k->skorBagian())),
                [$k->jawaban_fasilitas, $k->jawaban_harapan, ucfirst($k->diisi_oleh), $k->updated_at->format('Y-m-d')],
            )),
        ];
    }

    private function angka(?float $v): ?string
    {
        return $v === null ? null : str_replace('.', ',', (string) round($v, 2));
    }
}
