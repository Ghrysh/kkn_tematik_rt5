@php
    $waPesan = "Assalamualaikum Bapak/Ibu {$k->nama_kk}, ini link laporan harian pilah sampah RT ".config('pilah.wilayah.rt').": {$k->linkMasuk()} (Kode: {$k->kode}, PIN: {$k->pin}).";
    $waLink = $k->linkWhatsapp($waPesan);
    $bagian = config('pilah.bagian');
@endphp
<x-layout :judul="$k->kode.' · '.$k->nama_kk" lebar="max-w-5xl" navigasi="admin">
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-zinc-600 tabular-nums">{{ $k->kode }} · Rumah No. {{ $k->rumah->nomor_rumah }}</p>
                <h1 class="text-2xl font-semibold text-zinc-900 text-balance">{{ $k->nama_kk }}</h1>
                <p class="text-sm text-zinc-600">{{ $k->alamat }} · {{ $k->jumlah_anggota }} orang</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.keluarga.lapor', $k) }}" class="btn-utama btn-kecil">Catat sampah</a>
                <a href="{{ route('admin.keluarga.kartu', $k) }}" class="btn-kedua btn-kecil">Kartu QR</a>
                <a href="{{ route('admin.keluarga.edit', $k) }}" class="btn-kedua btn-kecil">Ubah data</a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom kiri: akses warga, LLDIKTI, kuesioner, kunjungan --}}
            <div class="space-y-5 lg:col-span-5">
                <section class="kartu p-5 space-y-3">
                    <h2 class="font-semibold text-zinc-900">Akses warga</h2>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <dt class="text-zinc-600">Kode rumah</dt>
                            <dd class="font-semibold text-zinc-900 tabular-nums">{{ $k->kode }}</dd>
                        </div>
                        <div>
                            <dt class="text-zinc-600">PIN</dt>
                            <dd class="font-semibold text-zinc-900 tabular-nums">{{ $k->pin }}</dd>
                        </div>
                    </dl>
                    <p class="text-xs text-zinc-600">
                        Materi dibaca: {{ $k->jumlahMateriDibaca() }}/{{ count(config('pilah.materi')) }}
                        @if($k->terakhir_masuk) · Terakhir masuk {{ $k->terakhir_masuk->diffForHumans() }} @endif
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        @if($waLink)
                            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-utama btn-kecil">Kirim link via WhatsApp</a>
                        @endif
                        <x-konfirmasi :aksi="route('admin.keluarga.pin', $k)"
                                      method="POST"
                                      label="Buat PIN baru"
                                      judul="Ganti PIN dan QR warga ini?"
                                      pesan="Kartu QR dan PIN yang lama tidak akan bisa dipakai lagi."
                                      kelas="btn-kedua btn-kecil" />
                    </div>
                </section>

                {{-- Acuan persis untuk copy-paste ke aplikasi LLDIKTI --}}
                <section class="kartu p-5 space-y-2 text-sm">
                    <h2 class="font-semibold text-zinc-900">Teks untuk aplikasi LLDIKTI</h2>
                    <dl class="space-y-1.5 rounded-lg bg-zinc-50 p-3">
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Nama KK</dt>
                            <dd class="font-medium text-zinc-900 select-all text-right">{{ $k->nama_kk }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Jml. anggota</dt>
                            <dd class="font-medium text-zinc-900 tabular-nums select-all">{{ $k->jumlah_anggota }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Alamat</dt>
                            <dd class="font-medium text-zinc-900 select-all text-right">{{ $k->alamat }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="kartu p-5 space-y-3">
                    <h2 class="font-semibold text-zinc-900">Kuesioner</h2>
                    @foreach(['pre' => ['label' => 'Pre-test (awal)', 'data' => $k->pretest], 'post' => ['label' => 'Post-test (akhir)', 'data' => $k->posttest]] as $jenis => $item)
                        <div class="flex items-center justify-between gap-3 border-t border-zinc-100 pt-3 first:border-0 first:pt-0">
                            <div class="text-sm">
                                <p class="font-medium text-zinc-900">{{ $item['label'] }}</p>
                                @if($item['data'])
                                    <p class="text-zinc-600 tabular-nums">
                                        Skor rata-rata: {{ number_format($item['data']->skorTotal() ?? 0, 2, ',', '.') }}
                                        ({{ $item['data']->sudahPaham() ? 'Paham' : 'Perlu edukasi' }})
                                    </p>
                                @else
                                    <p class="text-zinc-600">Belum diisi</p>
                                @endif
                            </div>
                            <a href="{{ route('admin.keluarga.kuesioner', [$k, $jenis]) }}" class="btn-kedua btn-kecil">
                                {{ $item['data'] ? 'Lihat / ubah' : 'Isi' }}
                            </a>
                        </div>
                    @endforeach
                </section>

                <section class="kartu p-5 space-y-3">
                    <h2 class="font-semibold text-zinc-900">Catat kunjungan</h2>
                    <form method="POST" action="{{ route('admin.kunjungan.store', $k) }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="tgl_kunjungan" class="sr-only">Tanggal kunjungan</label>
                                <input id="tgl_kunjungan" name="tanggal" type="date" value="{{ today()->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}" class="input text-sm tabular-nums" required>
                            </div>
                            <div>
                                <label for="jenis_kunjungan" class="sr-only">Jenis kunjungan</label>
                                <select id="jenis_kunjungan" name="jenis" class="input text-sm">
                                    @foreach(config('pilah.jenis_kunjungan') as $jk => $jl)
                                        <option value="{{ $jk }}">{{ $jl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="catatan_kunjungan" class="sr-only">Catatan kunjungan</label>
                            <input id="catatan_kunjungan" name="catatan" type="text" placeholder="Catatan singkat (opsional)" class="input text-sm">
                        </div>
                        <button type="submit" class="btn-kedua btn-kecil w-full">Simpan kunjungan</button>
                    </form>

                    @if($k->kunjungan->isNotEmpty())
                        <ul class="divide-y divide-zinc-100 border-t border-zinc-200 pt-2 text-sm">
                            @foreach($k->kunjungan as $kj)
                                <li class="flex items-start justify-between gap-2 py-2">
                                    <div>
                                        <p class="font-medium text-zinc-900">
                                            {{ config('pilah.jenis_kunjungan')[$kj->jenis] ?? $kj->jenis }}
                                            <span class="font-normal text-zinc-600 tabular-nums">· {{ $kj->tanggal->format('d/m/Y') }}</span>
                                        </p>
                                        @if($kj->catatan)<p class="text-zinc-600">{{ $kj->catatan }}</p>@endif
                                    </div>
                                    <form method="POST" action="{{ route('admin.kunjungan.destroy', $kj) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-zinc-500 hover:text-red-700">Hapus</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            {{-- Kolom kanan: riwayat laporan sampah & hapus KK --}}
            <div class="space-y-5 lg:col-span-7">
                <section class="kartu p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-zinc-900">Laporan harian sampah</h2>
                        <a href="{{ route('admin.keluarga.lapor', $k) }}" class="btn-kedua btn-kecil">Tambah laporan</a>
                    </div>

                    @if($laporan->isEmpty())
                        <p class="text-sm text-zinc-600">Belum ada laporan sampah dari keluarga ini.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm tabular-nums">
                                <thead class="border-b border-zinc-200 text-zinc-600">
                                    <tr>
                                        <th class="py-2 pr-3 font-medium">Tanggal</th>
                                        <th class="py-2 px-2 font-medium">Pilah</th>
                                        <th class="py-2 px-2 font-medium text-right">Org</th>
                                        <th class="py-2 px-2 font-medium text-right">Anorg</th>
                                        <th class="py-2 px-2 font-medium text-right">Residu</th>
                                        <th class="py-2 pl-2 font-medium text-right">LLDIKTI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-100">
                                    @foreach($laporan as $l)
                                        <tr>
                                            <td class="py-2.5 pr-3">
                                                <a href="{{ route('admin.keluarga.lapor', [$k, 'tanggal' => $l->tanggal->format('Y-m-d')]) }}" class="font-medium text-zinc-900 hover:underline">
                                                    {{ $l->tanggal->format('d/m/Y') }}
                                                </a>
                                                @if($l->foto)
                                                    <a href="{{ asset('storage/'.$l->foto) }}" target="_blank" rel="noopener" class="ml-1 text-xs tautan">Foto</a>
                                                @endif
                                                @if($l->catatan)
                                                    <p class="text-xs text-zinc-600">{{ $l->catatan }}</p>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-2 text-zinc-800">{{ ucfirst($l->status_pilah) }}</td>
                                            <td class="py-2.5 px-2 text-right">{{ $l->organik_kg }}</td>
                                            <td class="py-2.5 px-2 text-right">{{ $l->anorganik_kg }}</td>
                                            <td class="py-2.5 px-2 text-right">{{ $l->residu_kg }}</td>
                                            <td class="py-2.5 pl-2 text-right">
                                                <form method="POST" action="{{ route('admin.laporan.lldikti', $l) }}">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-xs font-medium {{ $l->sudah_input_lldikti ? 'text-emerald-800' : 'text-zinc-600 underline' }}">
                                                        {{ $l->sudah_input_lldikti ? 'Sudah' : 'Tandai' }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <div class="flex justify-end">
                    <x-konfirmasi :aksi="route('admin.keluarga.destroy', $k)"
                                  label="Hapus KK"
                                  judul="Hapus KK {{ $k->nama_kk }}?"
                                  pesan="Semua kuesioner, kunjungan, dan laporan sampah keluarga ini akan ikut terhapus." />
                </div>
            </div>
        </div>
    </div>
</x-layout>
