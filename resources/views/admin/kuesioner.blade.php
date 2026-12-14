<x-layout judul="Rekap Kuesioner RW {{ config('pilah.wilayah.rw') }}" lebar="max-w-5xl" navigasi="admin">
    <div class="space-y-5">
        {{-- Header & Tombol Ekspor --}}
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-[#546960]">RW {{ config('pilah.wilayah.rw') }} · Kel. {{ config('pilah.wilayah.kelurahan') }}</p>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#14201b]">Rekap Kuesioner</h1>
                <p class="text-sm text-[#546960]">Rata-rata jawaban warga pada skala 1 (rendah) hingga 5 (tinggi).</p>
            </div>
            <a href="{{ route('admin.ekspor', 'kuesioner') }}" class="btn-kedua btn-kecil">
                <svg class="size-4 text-[#156147]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Unduh CSV</span>
            </a>
        </div>

        {{-- 3 Kartu Ringkasan Utama --}}
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div class="kartu p-4 space-y-1">
                <p class="text-xs font-semibold text-[#546960]">Pre-test (Awal)</p>
                <p class="text-2xl font-extrabold text-[#14201b] tabular-nums">{{ $jumlahPre }} <span class="text-xs font-semibold text-[#546960]">KK</span></p>
                <p class="text-xs text-[#546960] tabular-nums">
                    Rata-rata: <strong class="text-[#156147]">{{ $rataTotalPre !== null ? number_format($rataTotalPre, 2, ',', '.') : '-' }}</strong> / 5
                </p>
            </div>

            <div class="kartu p-4 space-y-1">
                <p class="text-xs font-semibold text-[#546960]">Post-test (Akhir)</p>
                <p class="text-2xl font-extrabold text-[#14201b] tabular-nums">{{ $jumlahPost }} <span class="text-xs font-semibold text-[#546960]">KK</span></p>
                <p class="text-xs text-[#546960] tabular-nums">
                    Rata-rata: <strong class="text-[#156147]">{{ $rataTotalPost !== null ? number_format($rataTotalPost, 2, ',', '.') : '-' }}</strong> / 5
                </p>
            </div>

            <div class="kartu col-span-2 sm:col-span-1 p-4 space-y-1">
                <p class="text-xs font-semibold text-[#546960]">Perubahan Skor</p>
                @if($rataTotalPre !== null && $rataTotalPost !== null)
                    @php $selisih = round($rataTotalPost - $rataTotalPre, 2); @endphp
                    <p class="text-2xl font-extrabold tabular-nums {{ $selisih >= 0 ? 'text-[#156147]' : 'text-rose-700' }}">
                        {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 2, ',', '.') }}
                    </p>
                    <p class="text-xs text-[#546960]">Selisih Post-test vs Pre-test</p>
                @else
                    <p class="text-lg font-bold text-[#546960]">Menunggu Post-test</p>
                    <p class="text-xs text-[#546960]">Akan muncul setelah warga mengisi Post-test</p>
                @endif
            </div>
        </section>

        @if($jumlahPre === 0 && $jumlahPost === 0)
            <div class="kartu p-10 text-center space-y-2">
                <p class="text-base font-bold text-[#14201b]">Belum ada jawaban kuesioner</p>
                <p class="text-xs text-[#546960]">Hasil rekap otomatis muncul begitu warga mengisi Pre-test atau Post-test.</p>
            </div>
        @else
            {{-- Rekap per Bagian (Accordion Ringkas & Visual) --}}
            <section class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <h2 class="text-sm font-extrabold text-[#14201b]">Ringkasan per Aspek (A – H)</h2>
                    <span class="text-xs text-[#546960]">Ketuk aspek untuk lihat rincian soal</span>
                </div>

                @foreach($bagian as $kode => $b)
                    @php
                        $nilaiUtama = $b['post'] ?? $b['pre'];
                        $persenPre = $b['pre'] !== null ? min(100, round(($b['pre'] / 5) * 100)) : 0;
                        $persenPost = $b['post'] !== null ? min(100, round(($b['post'] / 5) * 100)) : 0;
                        $kategori = null;
                        if ($nilaiUtama !== null) {
                            if ($b['terbalik']) {
                                $kategori = $nilaiUtama >= 3.5 ? ['Kendala Tinggi', 'bg-rose-50 text-rose-800'] : ['Kendala Rendah', 'bg-[#156147]/10 text-[#156147]'];
                            } else {
                                $kategori = $nilaiUtama >= 4.0 ? ['Baik', 'bg-[#156147]/12 text-[#156147]'] : ($nilaiUtama >= 3.0 ? ['Cukup', 'bg-white/80 text-[#3b4f47] ring-1 ring-[#14201b]/10'] : ['Perlu Edukasi', 'bg-rose-50 text-rose-800']);
                            }
                        }
                    @endphp
                    <article x-data="{ buka: false }" class="kartu overflow-hidden">
                        <button
                            type="button"
                            @click="buka = !buka"
                            class="w-full cursor-pointer p-4 text-left transition-colors hover:bg-white/50"
                        >
                            <div class="flex items-start gap-3.5">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-2xl bg-[#156147]/12 text-sm font-extrabold text-[#156147]">
                                    {{ $kode }}
                                </span>
                                <div class="min-w-0 flex-1 space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <h3 class="text-sm sm:text-base font-extrabold text-[#14201b]">{{ $b['judul'] }}</h3>
                                            @if($b['terbalik'])
                                                <p class="text-[11px] text-[#546960]">Skor tinggi = kendala warga masih besar</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            @if($kategori)
                                                <span class="badge {{ $kategori[1] }}">{{ $kategori[0] }}</span>
                                            @endif
                                            <span class="text-xs font-bold text-[#546960]" x-text="buka ? '▲' : '▼'"></span>
                                        </div>
                                    </div>

                                    {{-- Bar Visual Pre & Post --}}
                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between text-xs tabular-nums">
                                                <span class="text-[#546960]">Pre-test</span>
                                                <strong class="text-[#14201b]">{{ $b['pre'] !== null ? number_format($b['pre'], 2, ',', '.') : '-' }} / 5</strong>
                                            </div>
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#156147]/12">
                                                <div class="h-full rounded-full bg-[#156147]/65" style="width: {{ $persenPre }}%"></div>
                                            </div>
                                        </div>

                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between text-xs tabular-nums">
                                                <span class="text-[#546960]">Post-test</span>
                                                <strong class="text-[#156147]">{{ $b['post'] !== null ? number_format($b['post'], 2, ',', '.') : '-' }} / 5</strong>
                                            </div>
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#156147]/12">
                                                <div class="h-full rounded-full bg-[#156147]" style="width: {{ $persenPost }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </button>

                        {{-- Rincian Pernyataan (Terbuka saat diklik) --}}
                        <div x-show="buka" x-cloak class="divide-y divide-[#14201b]/6 border-t border-[#14201b]/8 bg-white/45">
                            @foreach($b['soal'] as $no => $s)
                                <div class="flex flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="text-xs sm:text-sm text-[#24362e] leading-relaxed text-pretty">
                                        <span class="mr-1 font-bold text-[#156147] tabular-nums">{{ $no }}.</span>
                                        {{ $s['teks'] }}
                                    </p>
                                    <div class="flex shrink-0 items-center gap-2 text-xs tabular-nums">
                                        <span class="badge bg-white/85 text-[#4c6158] ring-1 ring-[#14201b]/10">
                                            Pre: <strong class="ml-0.5 text-[#14201b]">{{ $s['pre'] !== null ? number_format($s['pre'], 2, ',', '.') : '-' }}</strong>
                                        </span>
                                        <span class="badge bg-[#156147]/10 text-[#156147]">
                                            Post: <strong class="ml-0.5">{{ $s['post'] !== null ? number_format($s['post'], 2, ',', '.') : '-' }}</strong>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- Masukan & Harapan Warga --}}
            @if($terbuka->isNotEmpty())
                <section class="space-y-3">
                    <h2 class="px-1 text-sm font-extrabold text-[#14201b]">Masukan &amp; Harapan Warga ({{ $terbuka->count() }})</h2>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        @foreach($terbuka as $k)
                            <div class="kartu p-4 space-y-2.5 text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="rounded-lg bg-[#156147]/12 px-2 py-0.5 text-[11px] font-extrabold text-[#156147]">
                                            {{ $k->keluarga->rumah->label_rt ?? 'RW 04' }}
                                        </span>
                                        <p class="font-extrabold text-[#14201b] truncate">{{ $k->nama_responden }}</p>
                                    </div>
                                    <span class="badge shrink-0 bg-white/80 text-[#546960] ring-1 ring-[#14201b]/10">
                                        {{ $k->jenis === 'pre' ? 'Pre-test' : 'Post-test' }}
                                    </span>
                                </div>
                                @if($k->jawaban_fasilitas)
                                    <div class="rounded-xl bg-white/60 p-3 text-xs leading-relaxed text-[#2d4038]">
                                        <span class="block font-bold text-[#546960]">Kebutuhan fasilitas:</span>
                                        {{ $k->jawaban_fasilitas }}
                                    </div>
                                @endif
                                @if($k->jawaban_harapan)
                                    <div class="rounded-xl bg-white/60 p-3 text-xs leading-relaxed text-[#2d4038]">
                                        <span class="block font-bold text-[#546960]">Harapan untuk KKN:</span>
                                        {{ $k->jawaban_harapan }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-layout>
