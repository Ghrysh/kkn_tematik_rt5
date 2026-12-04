<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keluarga;
use App\Models\Kuesioner;
use App\Models\LaporanPilah;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EksporController extends Controller
{
    public function unduh(string $jenis): StreamedResponse
    {
        [$header, $baris] = match ($jenis) {
            'keluarga' => $this->keluarga(),
            'laporan' => $this->laporan(),
            'kuesioner' => $this->kuesioner(),
        };

        $nama = "rt".config('pilah.wilayah.rt')."-{$jenis}-".now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($header, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            fputcsv($out, $header, ';');
            foreach ($baris as $b) {
                fputcsv($out, $b, ';');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function keluarga(): array
    {
        $data = Keluarga::with(['rumah', 'pretest', 'posttest', 'laporanTerakhir', 'kunjungan', 'materiDibaca'])->orderBy('kode')->get();

        return [
            ['Kode', 'No. rumah', 'Nama kepala keluarga', 'Jumlah anggota', 'Alamat rumah', 'No. HP', 'Pre-test', 'Skor pre', 'Post-test', 'Skor post', 'Teredukasi', 'Status pilah terkini', 'Laporan terakhir'],
            $data->map(fn ($k) => [
                $k->kode, $k->rumah->nomor_rumah, $k->nama_kk, $k->jumlah_anggota, $k->alamat, $k->no_hp,
                $k->pretest ? 'Sudah' : 'Belum', $this->angka($k->pretest?->skorTotal()),
                $k->posttest ? 'Sudah' : 'Belum', $this->angka($k->posttest?->skorTotal()),
                $k->sudahTeredukasi() ? 'Ya' : 'Belum',
                config('pilah.status_pilah')[$k->statusPilahTerkini()] ?? 'Tidak ada laporan',
                $k->laporanTerakhir?->tanggal?->format('Y-m-d'),
            ]),
        ];
    }

    /** Kolom mengikuti form "Pendataan Sampah Penduduk" di aplikasi LLDIKTI. */
    private function laporan(): array
    {
        $data = LaporanPilah::with('keluarga.rumah')->orderBy('tanggal')->get();

        return [
            ['Tanggal', 'Kode', 'Nama kepala keluarga', 'Jumlah anggota', 'Alamat rumah', 'Penerapan pemilahan', 'Organik (kg)', 'Anorganik (kg)', 'Residu (kg)', 'Cara ukur', 'Dicatat oleh', 'Sudah input LLDIKTI', 'Catatan'],
            $data->map(fn ($l) => [
                $l->tanggal->format('Y-m-d'), $l->keluarga->kode, $l->keluarga->nama_kk, $l->keluarga->jumlah_anggota, $l->keluarga->alamat,
                $l->status_label, $this->angka($l->organik_kg), $this->angka($l->anorganik_kg), $this->angka($l->residu_kg),
                $l->cara_ukur === 'timbang' ? 'Ditimbang' : 'Perkiraan wadah', ucfirst($l->dicatat_oleh),
                $l->sudah_input_lldikti ? 'Sudah' : 'Belum', $l->catatan,
            ]),
        ];
    }

    private function kuesioner(): array
    {
        $soal = collect(config('pilah.bagian'))->flatMap(fn ($b) => array_keys($b['soal']))->all();
        $data = Kuesioner::with('keluarga.rumah')->get()->sortBy(fn ($k) => [$k->keluarga->kode, $k->jenis]);

        return [
            array_merge(['Kode', 'Jenis', 'Nama responden', 'Alamat', 'Usia', 'Pendidikan', 'Pekerjaan', 'Jumlah anggota keluarga'],
                array_map(fn ($n) => "P$n", $soal),
                array_map(fn ($b) => "Rata-rata $b", array_keys(config('pilah.bagian'))),
                ['Fasilitas yang dibutuhkan', 'Harapan', 'Diisi oleh', 'Tanggal isi']),
            $data->map(fn ($k) => array_merge(
                [$k->keluarga->kode, $k->jenis === 'pre' ? 'Pre-test' : 'Post-test', $k->nama_responden, $k->keluarga->alamat, $k->usia, $k->pendidikan, $k->pekerjaan, $k->keluarga->jumlah_anggota],
                array_map(fn ($n) => $k->nilai($n), $soal),
                array_map(fn ($v) => $this->angka($v), array_values($k->skorBagian())),
                [$k->jawaban_fasilitas, $k->jawaban_harapan, ucfirst($k->diisi_oleh), $k->updated_at->format('Y-m-d')],
            )),
        ];
    }

    /** Desimal dengan koma agar langsung terbaca sebagai angka di Excel berbahasa Indonesia. */
    private function angka(?float $v): ?string
    {
        return $v === null ? null : str_replace('.', ',', (string) round($v, 2));
    }
}
