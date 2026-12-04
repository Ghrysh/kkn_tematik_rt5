<?php

namespace Database\Seeders;

use App\Models\Keluarga;
use App\Models\Kunjungan;
use App\Models\Kuesioner;
use App\Models\LaporanPilah;
use App\Models\Rumah;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk mencoba tampilan. JANGAN dijalankan di server sungguhan.
 * php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $nama = ['Asep Sunandar', 'Siti Aminah', 'Dedi Supriadi', 'Euis Komariah', 'Ujang Rohman', 'Neneng Hasanah', 'Agus Salim', 'Iis Dahlia', 'Cecep Hidayat', 'Yati Suryati', 'Encep Saepudin', 'Lilis Suryani'];

        foreach ($nama as $i => $n) {
            $no = $i < 10 ? (string) ($i + 1) : '10';
            $rumah = Rumah::firstOrCreate(['nomor_rumah' => $no], ['alamat' => "Jl. Nyengseret No. $no, RT 05/RW 04, Kel. Nyengseret"]);
            $k = Keluarga::create(['rumah_id' => $rumah->id, 'nama_kk' => $n, 'jumlah_anggota' => rand(2, 6), 'no_hp' => '0812'.rand(10000000, 99999999)]);

            if ($i < 9) {
                $dasar = $i < 4 ? 4 : 2;
                $jawaban = [];
                foreach (range(1, 31) as $q) {
                    $jawaban[$q] = max(1, min(5, $dasar + rand(-1, 1)));
                }
                Kuesioner::create(['keluarga_id' => $k->id, 'jenis' => 'pre', 'nama_responden' => $n, 'usia' => rand(25, 65), 'pendidikan' => ['SD', 'SMP', 'SMA'][rand(0, 2)], 'pekerjaan' => 'Ibu rumah tangga', 'jawaban' => $jawaban, 'jawaban_fasilitas' => 'Tempat sampah terpilah di tiap gang.', 'jawaban_harapan' => 'Ada pendampingan rutin.']);
            }

            if ($i < 6) {
                Kunjungan::create(['keluarga_id' => $k->id, 'tanggal' => today()->subDays(rand(3, 10)), 'jenis' => 'edukasi', 'catatan' => 'Penjelasan 3 wadah sampah.']);
            }

            if ($i < 8) {
                foreach (range(0, 6) as $d) {
                    if (rand(0, 3) === 0) {
                        continue;
                    }
                    LaporanPilah::create([
                        'keluarga_id' => $k->id, 'tanggal' => today()->subDays($d),
                        'status_pilah' => $i < 5 ? 'ya' : ['sebagian', 'tidak'][rand(0, 1)],
                        'organik_kg' => rand(5, 25) / 10, 'anorganik_kg' => rand(2, 10) / 10, 'residu_kg' => rand(1, 8) / 10,
                        'cara_ukur' => 'perkiraan', 'sudah_input_lldikti' => $d > 2,
                    ]);
                }
            }
        }
    }
}
