<x-layout judul="Dashboard Monitoring RW {{ config('pilah.wilayah.rw') }}" lebar="max-w-6xl" navigasi="admin">
    {{-- Hero Banner --}}
    <div class="hero-hijau -mx-4 -mt-5 rounded-b-[2rem] px-5 pt-5 pb-16 md:mx-0 md:mt-0 md:rounded-3xl md:p-6">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-emerald-50">
                Kel. {{ config('pilah.wilayah.kelurahan') }} · Kec. {{ config('pilah.wilayah.kecamatan') }}
            </span>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-white text-balance">
                Monitoring Edukasi RW {{ config('pilah.wilayah.rw') }}
            </h1>
        </div>

        <div class="mt-5 rounded-2xl bg-emerald-950/30 p-4 backdrop-blur-xs space-y-2.5">
            <div class="flex items-baseline justify-between gap-2 tabular-nums">
                <span class="text-xs font-medium text-emerald-100">Capaian warga teredukasi se-RW {{ config('pilah.wilayah.rw') }} (RT 01 – RT 09)</span>
                <span class="text-xl font-bold text-white">{{ number_format($persenTeredukasi, 1, ',', '.') }}%</span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-emerald-950/50">
                <div class="h-full rounded-full bg-emerald-200 transition-[width] duration-300" style="width: {{ min(100, $persenTeredukasi) }}%"></div>
            </div>
        </div>
    </div>

    <div class="relative z-10 -mt-9 md:mt-5 space-y-5">
        {{-- 5 Kartu Statistik Utama (Liquid Glass dengan blur kuat) --}}
        <section aria-label="Statistik utama" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            <div class="kartu backdrop-blur-3xl p-4 space-y-2">
                <span class="text-xs font-semibold text-[#4b5e56]">Rumah</span>
                <p class="text-2xl font-extrabold text-[#14201b] tabular-nums">{{ $jumlahRumah }}</p>
                <p class="text-xs text-[#546960]">Unit terdata</p>
            </div>

            <div class="kartu backdrop-blur-3xl p-4 space-y-2">
                <span class="text-xs font-semibold text-[#4b5e56]">Keluarga</span>
                <p class="text-2xl font-extrabold text-[#14201b] tabular-nums">{{ $totalKk }} <span class="text-xs font-medium text-[#546960]">KK</span></p>
                <p class="text-xs text-[#546960] tabular-nums">{{ $jumlahJiwa }} jiwa</p>
            </div>

            <div class="kartu p-4 space-y-2">
                <span class="text-xs font-semibold text-zinc-500">Teredukasi</span>
                <p class="text-2xl font-bold text-emerald-800 tabular-nums">{{ $teredukasi }}<span class="text-sm font-medium text-zinc-400">/{{ $totalKk }}</span></p>
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-100">
                    <div class="h-full rounded-full bg-emerald-600" style="width: {{ $totalKk ? round($teredukasi / $totalKk * 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="kartu p-4 space-y-2">
                <span class="text-xs font-semibold text-zinc-500">Pre-test</span>
                <p class="text-2xl font-bold text-zinc-900 tabular-nums">{{ $sudahPre }}<span class="text-sm font-medium text-zinc-400">/{{ $totalKk }}</span></p>
                <p class="text-xs text-zinc-500 tabular-nums">{{ $pahamPre }} KK paham</p>
            </div>

            <div class="kartu col-span-2 sm:col-span-1 border-emerald-200 bg-emerald-50/70 p-4 space-y-2">
                <span class="text-xs font-bold text-emerald-900">Rata-rata Game</span>
                <p class="text-2xl font-bold text-emerald-950 tabular-nums">{{ number_format($rataSkorGame, 0) }}<span class="text-sm font-medium text-emerald-700">/100</span></p>
                <p class="text-xs text-emerald-800 tabular-nums">{{ $jumlahMainGame }} KK sudah bermain</p>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            {{-- Rekap per RT (RT 01 - RT 09) --}}
            <section class="kartu p-5 lg:col-span-7 space-y-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 class="text-lg font-bold text-zinc-900">Sebaran Warga per RT (RT 01 – RT 09)</h2>
                    <span class="text-xs text-zinc-500">Klik RT untuk lihat warga</span>
                </div>

                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    @foreach($rekapRt as $r)
                        <a href="{{ route('admin.rumah.index', ['rt' => $r['rt']]) }}"
                           class="rounded-2xl border border-zinc-200/80 bg-zinc-50/50 p-3.5 transition-all hover:border-emerald-300 hover:bg-emerald-50/40">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-extrabold text-emerald-900">RT {{ $r['rt'] }}</span>
                                <span class="badge bg-white text-zinc-700 ring-1 ring-zinc-200 tabular-nums">{{ $r['kk'] }} KK</span>
                            </div>
                            <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-zinc-200">
                                <div class="h-full rounded-full bg-emerald-600" style="width: {{ $r['persen'] }}%"></div>
                            </div>
                            <p class="mt-2 text-[11px] font-medium text-zinc-600 tabular-nums">
                                Edukasi: <strong>{{ $r['teredukasi'] }}</strong> · Pre-test: <strong>{{ $r['pretest'] }}</strong>
                            </p>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Kolom Kanan: Perlu Pendampingan & Ekspor --}}
            <div class="space-y-5 lg:col-span-5">
                <section class="kartu p-5 space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-zinc-900">Perlu pendampingan</h2>
                        <a href="{{ route('admin.rumah.index') }}" class="text-xs font-semibold text-emerald-700">Semua warga</a>
                    </div>

                    @if($perluPendampingan->isEmpty())
                        <div class="rounded-2xl bg-emerald-50/70 p-4 text-sm font-medium text-emerald-900">
                            Semua warga terdata sudah teredukasi dan mengisi pre-test.
                        </div>
                    @else
                        <ul class="divide-y divide-zinc-100 text-sm">
                            @foreach($perluPendampingan as $k)
                                <li class="flex items-center justify-between gap-3 py-2.5">
                                    <div class="min-w-0 space-y-1">
                                        <a href="{{ route('admin.keluarga.show', $k) }}" class="font-bold text-zinc-900 hover:text-emerald-700 truncate block">
                                            {{ $k->rumah->label_rt }} · {{ $k->nama_kk }}
                                        </a>
                                        <div class="flex flex-wrap gap-1">
                                            @if(!$k->pretest)
                                                <span class="badge bg-zinc-100 text-zinc-700">Belum pre-test</span>
                                            @endif
                                            @if(!$k->sudahTeredukasi())
                                                <span class="badge bg-emerald-50 text-emerald-800">Materi {{ $k->jumlahMateriDibaca() }}/{{ $jumlahMateri }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.keluarga.show', $k) }}" class="btn-kedua btn-kecil shrink-0">Detail</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class="kartu p-5 space-y-4">
                    <h2 class="text-lg font-bold text-zinc-900">Kontrol &amp; Unduh Rekap</h2>

                    <form method="POST" action="{{ route('admin.pengaturan.posttest') }}" class="flex items-center justify-between gap-3 rounded-2xl bg-zinc-50 p-3.5">
                        @csrf
                        <input type="hidden" name="buka" value="{{ $posttestDibuka ? 0 : 1 }}">
                        <div>
                            <p class="text-sm font-bold text-zinc-900">Kuesioner Akhir (Post-test)</p>
                            <p class="text-xs text-zinc-600 tabular-nums">{{ $posttestDibuka ? 'Dibuka untuk warga' : 'Masih ditutup' }} · {{ $sudahPost }}/{{ $totalKk }} selesai</p>
                        </div>
                        <button type="submit" class="{{ $posttestDibuka ? 'btn-kedua' : 'btn-utama' }} btn-kecil">
                            {{ $posttestDibuka ? 'Tutup' : 'Buka' }}
                        </button>
                    </form>

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <a href="{{ route('admin.ekspor', 'keluarga') }}" class="btn-kedua btn-kecil">CSV Warga RW 04</a>
                        <a href="{{ route('admin.ekspor', 'kuesioner') }}" class="btn-kedua btn-kecil">CSV Kuesioner</a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layout>
