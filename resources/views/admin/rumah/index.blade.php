@php $totalMateri = count(config('pilah.materi')); @endphp
<x-layout judul="Data Warga RW {{ config('pilah.wilayah.rw') }}" lebar="max-w-5xl" navigasi="admin">
    <div class="space-y-5">
        {{-- Header & Ringkasan Cepat --}}
        <div class="space-y-1">
            <p class="text-xs font-semibold text-[#546960]">RW {{ config('pilah.wilayah.rw') }} · Kel. {{ config('pilah.wilayah.kelurahan') }}</p>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#14201b]">
                Data Warga {{ $rt !== '' ? 'RT '.$rt : 'Semua RT' }}
            </h1>
            <p class="text-sm text-[#546960] tabular-nums">
                <strong>{{ $totalKk }}</strong> keluarga ({{ $totalJiwa }} jiwa) · <strong>{{ $totalTeredukasi }}</strong> sudah teredukasi
            </p>
        </div>

        {{-- Pencarian & Filter RT --}}
        <div class="kartu p-4 space-y-3">
            <form method="GET" action="{{ route('admin.rumah.index') }}" class="flex gap-2">
                @if($rt !== '')
                    <input type="hidden" name="rt" value="{{ $rt }}">
                @endif
                <label for="cari" class="sr-only">Cari nama warga, alamat, atau nomor rumah</label>
                <input id="cari" name="cari" type="search" value="{{ $cari }}"
                       placeholder="Cari nama warga, nomor rumah, atau alamat..."
                       class="input flex-1">
                <button type="submit" class="btn-utama btn-kecil px-5">Cari</button>
                @if($cari || $rt !== '')
                    <a href="{{ route('admin.rumah.index') }}" class="btn-kedua btn-kecil">Reset</a>
                @endif
            </form>

            {{-- Filter Pill RT 01 - RT 09 --}}
            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                <a href="{{ route('admin.rumah.index', array_filter(['cari' => $cari])) }}"
                   class="shrink-0 rounded-xl px-3 py-1.5 text-xs font-bold transition-colors {{ $rt === '' ? 'bg-[#156147] text-white shadow-2xs' : 'border border-white/80 bg-white/65 text-[#4c6158] hover:bg-white' }}">
                    Semua RT
                </a>
                @foreach($daftarRt as $itemRt)
                    <a href="{{ route('admin.rumah.index', array_filter(['rt' => $itemRt, 'cari' => $cari])) }}"
                       class="shrink-0 rounded-xl px-3 py-1.5 text-xs font-bold transition-colors {{ $rt === $itemRt ? 'bg-[#156147] text-white shadow-2xs' : 'border border-white/80 bg-white/65 text-[#4c6158] hover:bg-white' }}">
                        RT {{ $itemRt }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Daftar Kartu Warga yang Ramah & Mudah Dibaca --}}
        @if($warga->isEmpty())
            <div class="kartu p-10 text-center space-y-2">
                <p class="text-base font-bold text-[#14201b]">
                    {{ ($cari || $rt !== '') ? 'Tidak ada warga yang cocok dengan filter ini.' : 'Belum ada warga yang mendaftar.' }}
                </p>
                <p class="text-xs text-[#546960]">
                    Warga akan otomatis muncul di sini begitu mendaftar melalui halaman utama.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3.5 md:grid-cols-2">
                @foreach($warga as $k)
                    @php
                        $materiDone = $k->jumlahMateriDibaca();
                        $persenMateri = $totalMateri > 0 ? round($materiDone / $totalMateri * 100) : 0;
                        $skorGame = (int) ($k->skor_game ?? 0);
                    @endphp
                    <a href="{{ route('admin.keluarga.show', $k) }}" class="kartu-aksi block p-4 space-y-3.5">
                        {{-- Baris Atas: Nama, RT, & Status Edukasi --}}
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-lg bg-[#156147]/12 px-2 py-0.5 text-[11px] font-extrabold text-[#156147]">
                                        {{ $k->rumah->label_rt }}
                                    </span>
                                    <span class="text-xs font-medium text-[#546960]">
                                        Rumah No. {{ $k->rumah->nomor_rumah }} · {{ $k->jumlah_anggota }} jiwa
                                    </span>
                                </div>
                                <h2 class="mt-1.5 text-base font-extrabold text-[#14201b] truncate">{{ $k->nama_kk }}</h2>
                                <p class="text-xs text-[#546960] truncate">{{ $k->alamat }}</p>
                            </div>

                            <span class="badge shrink-0 {{ $k->sudahTeredukasi() ? 'bg-[#156147] text-white' : 'bg-white/80 text-[#546960] ring-1 ring-[#14201b]/10' }}">
                                {{ $k->sudahTeredukasi() ? 'Teredukasi' : 'Proses' }}
                            </span>
                        </div>

                        {{-- Progres Materi Visual --}}
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-[#546960]">Progres Edukasi</span>
                                <span class="font-bold text-[#14201b] tabular-nums">{{ $materiDone }}/{{ $totalMateri }} Materi</span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#156147]/12">
                                <div class="h-full rounded-full bg-[#156147]" style="width: {{ $persenMateri }}%"></div>
                            </div>
                        </div>

                        {{-- Baris Bawah: Status Kuesioner, Skor Game, & Aksi --}}
                        <div class="flex items-center justify-between gap-2 border-t border-[#14201b]/6 pt-2.5 text-xs">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="badge {{ $k->pretest ? 'bg-[#156147]/10 text-[#156147]' : 'bg-white/75 text-[#6b7e76] ring-1 ring-[#14201b]/10' }}">
                                    {{ $k->pretest ? 'Pre-test ✓' : 'Belum Pre-test' }}
                                </span>
                                @if($k->posttest)
                                    <span class="badge bg-[#156147]/10 text-[#156147]">Post-test ✓</span>
                                @endif
                                <span class="badge bg-white/75 text-[#3b4f47] ring-1 ring-[#14201b]/10 tabular-nums">
                                    Game: {{ $skorGame }}/100
                                </span>
                            </div>
                            <span class="shrink-0 font-bold text-[#156147]">Detail ›</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
