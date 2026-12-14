@php
    $waPesan = "Assalamualaikum Bapak/Ibu {$k->nama_kk}, ini link edukasi pilah sampah RW ".config('pilah.wilayah.rw')." Kel. ".config('pilah.wilayah.kelurahan').": {$k->linkMasuk()} (langsung masuk tanpa perlu login).";
    $waLink = $k->linkWhatsapp($waPesan);
    $daftarMateri = config('pilah.materi');
    $dibaca = $k->materiDibaca->pluck('materi')->all();
@endphp
<x-layout :judul="$k->kode.' · '.$k->nama_kk" lebar="max-w-5xl" navigasi="admin">
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-emerald-800 tabular-nums">{{ $k->rumah->label_rt }} / RW {{ config('pilah.wilayah.rw') }} · {{ $k->kode }} · Rumah No. {{ $k->rumah->nomor_rumah }}</p>
                <h1 class="text-2xl font-bold text-zinc-900 text-balance">{{ $k->nama_kk }}</h1>
                <p class="text-sm text-zinc-600">{{ $k->alamat }} · {{ $k->jumlah_anggota }} orang</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($waLink)
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-utama btn-kecil">Kirim Link via WA</a>
                @endif
                <a href="{{ route('admin.keluarga.edit', $k) }}" class="btn-kedua btn-kecil">Ubah data</a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom kiri: Kuesioner, LLDIKTI, Kunjungan --}}
            <div class="space-y-5 lg:col-span-5">
                <section class="kartu p-5 space-y-2 text-sm">
                    <h2 class="font-bold text-zinc-900">Data Ringkas Keluarga</h2>
                    <dl class="space-y-1.5 rounded-xl bg-zinc-50 p-3">
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Nama KK</dt>
                            <dd class="font-medium text-zinc-900 select-all text-right">{{ $k->nama_kk }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Wilayah</dt>
                            <dd class="font-medium text-zinc-900">{{ $k->rumah->label_rt }} / RW {{ config('pilah.wilayah.rw') }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Jml. anggota</dt>
                            <dd class="font-medium text-zinc-900 tabular-nums">{{ $k->jumlah_anggota }} orang</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-zinc-600">Alamat</dt>
                            <dd class="font-medium text-zinc-900 select-all text-right">{{ $k->alamat }}</dd>
                        </div>
                        @if($k->terakhir_masuk)
                            <div class="flex justify-between gap-2">
                                <dt class="text-zinc-600">Terakhir aktif</dt>
                                <dd class="font-medium text-zinc-900">{{ $k->terakhir_masuk->diffForHumans() }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <section class="kartu p-5 space-y-3">
                    <h2 class="font-bold text-zinc-900">Kuesioner</h2>
                    @foreach(['pre' => ['label' => 'Pre-test (awal)', 'data' => $k->pretest], 'post' => ['label' => 'Post-test (akhir)', 'data' => $k->posttest]] as $jenis => $item)
                        <div class="flex items-center justify-between gap-3 border-t border-zinc-100 pt-3 first:border-0 first:pt-0">
                            <div class="text-sm">
                                <p class="font-semibold text-zinc-900">{{ $item['label'] }}</p>
                                @if($item['data'])
                                    <p class="text-zinc-600 tabular-nums">
                                        Skor rata-rata: {{ number_format($item['data']->skorTotal() ?? 0, 2, ',', '.') }}
                                        ({{ $item['data']->sudahPaham() ? 'Paham' : 'Perlu edukasi' }})
                                    </p>
                                @else
                                    <p class="text-zinc-500">Belum diisi</p>
                                @endif
                            </div>
                            <a href="{{ route('admin.keluarga.kuesioner', [$k, $jenis]) }}" class="btn-kedua btn-kecil">
                                {{ $item['data'] ? 'Lihat / ubah' : 'Isi' }}
                            </a>
                        </div>
                    @endforeach
                </section>

                <section class="kartu p-5 space-y-3">
                    <h2 class="font-bold text-zinc-900">Catat Kunjungan Lapangan</h2>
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

            {{-- Kolom kanan: Progres Edukasi & Skor Permainan --}}
            <div class="space-y-5 lg:col-span-7">
                <section class="kartu p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-zinc-900">Progres Edukasi &amp; Permainan</h2>
                        <span class="badge {{ $k->sudahTeredukasi() ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-100 text-zinc-600' }}">
                            {{ $k->sudahTeredukasi() ? 'Sudah Teredukasi' : 'Sedang Belajar' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4">
                            <p class="text-xs font-semibold text-emerald-800">Materi Selesai</p>
                            <p class="mt-1 text-2xl font-extrabold text-emerald-950 tabular-nums">{{ count($dibaca) }}/{{ count($daftarMateri) }}</p>
                        </div>
                        <div class="rounded-2xl border border-teal-200 bg-teal-50/70 p-4">
                            <p class="text-xs font-semibold text-teal-800">Skor Terbaik Game Pilah</p>
                            <p class="mt-1 text-2xl font-extrabold text-teal-950 tabular-nums">{{ $k->skor_game ?? 0 }}<span class="text-sm font-semibold text-teal-700">/100</span></p>
                            <p class="text-[11px] text-teal-800">Dimainkan {{ $k->main_game_count ?? 0 }} kali</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        @foreach($daftarMateri as $slug => $judulMateri)
                            @php $selesai = in_array($slug, $dibaca, true); @endphp
                            <div class="flex items-center justify-between rounded-xl border px-3.5 py-2.5 text-sm {{ $selesai ? 'border-emerald-200 bg-emerald-50/40' : 'border-zinc-200 bg-zinc-50/40' }}">
                                <span class="font-medium text-zinc-800">{{ $loop->iteration }}. {{ $judulMateri }}</span>
                                <span class="badge {{ $selesai ? 'bg-emerald-600 text-white' : 'bg-zinc-200 text-zinc-600' }}">
                                    {{ $selesai ? 'Selesai' : 'Belum' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <div class="flex justify-end">
                    <x-konfirmasi :aksi="route('admin.keluarga.destroy', $k)"
                                  label="Hapus KK"
                                  judul="Hapus KK {{ $k->nama_kk }}?"
                                  pesan="Semua data kuesioner dan progres belajar keluarga ini akan ikut terhapus." />
                </div>
            </div>
        </div>
    </div>
</x-layout>
