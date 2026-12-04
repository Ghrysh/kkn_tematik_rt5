<x-layout judul="Daftar Rumah dan Warga" lebar="max-w-6xl" navigasi="admin">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 text-balance">Data Rumah &amp; KK RT {{ config('pilah.wilayah.rt') }}</h1>
                <p class="text-sm text-zinc-600 tabular-nums">{{ $rumah->count() }} rumah ditemukan</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.rumah.create') }}" class="btn-utama btn-kecil">+ Tambah Rumah</a>
                <a href="{{ route('admin.keluarga.create') }}" class="btn-kedua btn-kecil">+ Tambah KK</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.rumah.index') }}" class="flex flex-wrap gap-2">
            <label for="cari" class="sr-only">Cari rumah atau nama kepala keluarga</label>
            <input id="cari" name="cari" type="search" value="{{ $cari }}"
                   placeholder="Cari nomor rumah, alamat, nama KK, atau kode..."
                   class="input max-w-md bg-white">
            <button type="submit" class="btn-utama btn-kecil px-5">Cari</button>
            @if($cari)
                <a href="{{ route('admin.rumah.index') }}" class="btn-kedua btn-kecil">Reset</a>
            @endif
        </form>

        @if($rumah->isEmpty())
            <div class="kartu p-10 text-center space-y-3">
                <p class="font-medium text-zinc-700">{{ $cari ? 'Tidak ada rumah yang cocok dengan pencarian.' : 'Belum ada data rumah di RT '.config('pilah.wilayah.rt').'.' }}</p>
                @if(!$cari)
                    <a href="{{ route('admin.rumah.create') }}" class="btn-utama">Tambah Rumah Pertama</a>
                @endif
            </div>
        @else
            <div class="space-y-4">
                @foreach($rumah as $r)
                    <section class="kartu overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 bg-emerald-50/50 px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-sm font-bold text-white tabular-nums">
                                    {{ $r->nomor_rumah }}
                                </span>
                                <div>
                                    <h2 class="font-bold text-zinc-900">Rumah No. {{ $r->nomor_rumah }}</h2>
                                    <p class="text-xs text-zinc-600">{{ $r->alamat }}</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.keluarga.create', ['rumah' => $r->id]) }}" class="btn-kedua btn-kecil">+ KK di sini</a>
                                <a href="{{ route('admin.rumah.edit', $r) }}" class="btn-kedua btn-kecil">Ubah</a>
                            </div>
                        </div>

                        @if($r->keluarga->isEmpty())
                            <p class="px-5 py-4 text-sm text-zinc-500">Belum ada KK tercatat di rumah ini.</p>
                        @else
                            <div class="divide-y divide-zinc-100">
                                @foreach($r->keluarga as $k)
                                    @php $status = $k->statusPilahTerkini(); @endphp
                                    <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 hover:bg-zinc-50/70 transition-colors">
                                        <div class="space-y-1.5">
                                            <p class="font-bold text-zinc-900">
                                                <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-bold text-zinc-700 tabular-nums">{{ $k->kode }}</span>
                                                <span class="ml-1">{{ $k->nama_kk }}</span>
                                                <span class="text-xs font-medium text-zinc-500 tabular-nums">({{ $k->jumlah_anggota }} jiwa)</span>
                                            </p>
                                            <div class="flex flex-wrap gap-1.5">
                                                <span class="badge {{ $k->pretest ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-100 text-zinc-600' }}">
                                                    {{ $k->pretest ? 'Pre-test OK' : 'Belum Pre-test' }}
                                                </span>
                                                <span class="badge {{ $k->sudahTeredukasi() ? 'bg-sky-100 text-sky-900' : 'bg-zinc-100 text-zinc-600' }}">
                                                    {{ $k->sudahTeredukasi() ? 'Teredukasi' : 'Belum Edukasi' }}
                                                </span>
                                                <span class="badge {{ $status === 'ya' ? 'bg-emerald-600 text-white' : ($status === 'sebagian' ? 'bg-teal-100 text-teal-900' : 'bg-zinc-100 text-zinc-600') }}">
                                                    {{ config('pilah.status_pilah')[$status] ?? 'Belum lapor 7hr' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('admin.keluarga.kartu', $k) }}" class="btn-kedua btn-kecil">Kartu QR</a>
                                            <a href="{{ route('admin.keluarga.show', $k) }}" class="btn-utama btn-kecil">Buka Detail</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
