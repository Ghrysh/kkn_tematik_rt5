@php
    $totalTimbulan = max(0.01, $timbulan->organik + $timbulan->anorganik + $timbulan->residu);
    $pOrg = $timbulan->jumlah ? round($timbulan->organik / $totalTimbulan * 100) : 0;
    $pAnorg = $timbulan->jumlah ? round($timbulan->anorganik / $totalTimbulan * 100) : 0;
    $pRes = $timbulan->jumlah ? max(0, 100 - $pOrg - $pAnorg) : 0;
    $maksHari = max(0.5, $hari->max(fn ($h) => $h['organik'] + $h['anorganik'] + $h['residu']));
@endphp
<x-layout judul="Ringkasan Monitoring RT {{ config('pilah.wilayah.rt') }}" lebar="max-w-6xl" navigasi="admin">
    {{-- Hero Banner --}}
    <div class="hero-hijau -mx-4 -mt-6 rounded-b-[2rem] px-5 pt-4 pb-16 shadow-sm md:mx-0 md:mt-0 md:rounded-3xl md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold text-emerald-50">
                    RW {{ config('pilah.wilayah.rw') }} · Kel. {{ config('pilah.wilayah.kelurahan') }}
                </span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-white text-balance">
                    Dashboard Monitoring RT {{ config('pilah.wilayah.rt') }}
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.rumah.create') }}" class="inline-flex min-h-10 items-center rounded-xl bg-white px-3.5 text-sm font-bold text-emerald-900 shadow-xs hover:bg-emerald-50 transition-colors duration-150">
                    + Rumah
                </a>
                <a href="{{ route('admin.keluarga.create') }}" class="inline-flex min-h-10 items-center rounded-xl bg-emerald-950/30 px-3.5 text-sm font-semibold text-white hover:bg-emerald-950/45 transition-colors duration-150">
                    + KK
                </a>
            </div>
        </div>

        <div class="mt-5 rounded-2xl bg-emerald-950/30 p-4 backdrop-blur-xs space-y-2.5">
            <div class="flex items-baseline justify-between gap-2 tabular-nums">
                <span class="text-xs font-medium text-emerald-100">Tingkat ketaatan pemilahan (7 hari terakhir)</span>
                <span class="text-xl font-bold text-white">{{ number_format($ketaatan, 1, ',', '.') }}%</span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-emerald-950/50">
                <div class="h-full rounded-full bg-emerald-200 transition-[width] duration-200" style="width: {{ min(100, $ketaatan) }}%"></div>
            </div>
        </div>
    </div>

    <div class="relative -mt-9 md:mt-5 space-y-5">
        {{-- 5 Kartu Statistik Berikon --}}
        <section aria-label="Statistik utama" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            <div class="kartu p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-zinc-500">Rumah</span>
                    <span class="flex size-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900 tabular-nums">{{ $jumlahRumah }}</p>
                <p class="text-xs text-zinc-500">Unit terdata</p>
            </div>

            <div class="kartu p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-zinc-500">Keluarga</span>
                    <span class="flex size-8 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900 tabular-nums">{{ $totalKk }} <span class="text-xs font-medium text-zinc-500">KK</span></p>
                <p class="text-xs text-zinc-500 tabular-nums">{{ $jumlahJiwa }} jiwa</p>
            </div>

            <div class="kartu p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-zinc-500">Teredukasi</span>
                    <span class="flex size-8 items-center justify-center rounded-xl bg-teal-100 text-teal-800">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900 tabular-nums">{{ $teredukasi }}<span class="text-sm font-medium text-zinc-400">/{{ $totalKk }}</span></p>
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-100">
                    <div class="h-full rounded-full bg-teal-600" style="width: {{ $totalKk ? round($teredukasi / $totalKk * 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="kartu p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-zinc-500">Pre-test</span>
                    <span class="flex size-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900 tabular-nums">{{ $sudahPre }}<span class="text-sm font-medium text-zinc-400">/{{ $totalKk }}</span></p>
                <p class="text-xs text-zinc-500 tabular-nums">{{ $pahamPre }} KK kategori paham</p>
            </div>

            <div class="kartu col-span-2 sm:col-span-1 border-emerald-200 bg-emerald-50/80 p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-emerald-900">Aktif Pilah</span>
                    <span class="flex size-8 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-emerald-950 tabular-nums">{{ $memilah }}<span class="text-sm font-medium text-emerald-700">/{{ $totalKk }}</span></p>
                <p class="text-xs text-emerald-800 tabular-nums">{{ $sebagian }} sebagian · {{ $aktifLapor }} lapor</p>
            </div>
        </section>

        @if($belumInputLldikti > 0)
            <div class="kartu flex flex-wrap items-center justify-between gap-3 border-emerald-200 bg-emerald-50/70 px-5 py-3.5">
                <p class="text-sm font-medium text-emerald-950 tabular-nums">
                    Ada <strong>{{ $belumInputLldikti }} laporan warga</strong> yang belum ditandai masuk ke web LLDIKTI.
                </p>
                <a href="{{ route('admin.laporan', ['lldikti' => 'belum']) }}" class="btn-utama btn-kecil">
                    Buka Antrean
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            {{-- Grafik & Komposisi Timbulan 7 Hari --}}
            <section class="kartu p-5 lg:col-span-7 space-y-5">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 class="text-lg font-bold text-zinc-900">Komposisi &amp; Tren 7 Hari</h2>
                    <span class="badge bg-zinc-100 text-zinc-700 tabular-nums">{{ $timbulan->jumlah }} laporan masuk</span>
                </div>

                {{-- Bar Komposisi --}}
                @if($timbulan->jumlah > 0)
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-zinc-100">
                        <div class="bg-emerald-600" style="width: {{ $pOrg }}%"></div>
                        <div class="bg-teal-400" style="width: {{ $pAnorg }}%"></div>
                        <div class="bg-zinc-400" style="width: {{ $pRes }}%"></div>
                    </div>
                @endif

                <div class="grid grid-cols-3 gap-2.5 text-sm">
                    <div class="rounded-2xl border border-emerald-200/70 bg-emerald-50/70 p-3">
                        <p class="text-xs font-semibold text-emerald-900">Organik ({{ $pOrg }}%)</p>
                        <p class="mt-0.5 text-lg font-bold text-emerald-950 tabular-nums">{{ number_format($timbulan->organik, 1, ',', '.') }} kg</p>
                    </div>
                    <div class="rounded-2xl border border-teal-200/70 bg-teal-50/70 p-3">
                        <p class="text-xs font-semibold text-teal-900">Anorganik ({{ $pAnorg }}%)</p>
                        <p class="mt-0.5 text-lg font-bold text-teal-950 tabular-nums">{{ number_format($timbulan->anorganik, 1, ',', '.') }} kg</p>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 bg-zinc-100/80 p-3">
                        <p class="text-xs font-semibold text-zinc-700">Residu ({{ $pRes }}%)</p>
                        <p class="mt-0.5 text-lg font-bold text-zinc-900 tabular-nums">{{ number_format($timbulan->residu, 1, ',', '.') }} kg</p>
                    </div>
                </div>

                {{-- Grafik Batang Harian --}}
                <div class="rounded-2xl bg-zinc-50 p-4">
                    <div class="grid grid-cols-7 items-end gap-2 h-32">
                        @foreach($hari as $h)
                            @php
                                $tot = $h['organik'] + $h['anorganik'] + $h['residu'];
                                $tinggi = $tot > 0 ? max(12, round($tot / $maksHari * 100)) : 4;
                            @endphp
                            <div class="flex h-full flex-col items-center justify-end gap-1.5">
                                <span class="text-[10px] font-semibold text-zinc-500 tabular-nums">{{ $tot > 0 ? number_format($tot, 1, ',', '.') : '' }}</span>
                                <div class="w-full max-w-8 overflow-hidden rounded-t-lg flex flex-col-reverse bg-zinc-200/70" style="height: {{ $tinggi }}%">
                                    @if($tot > 0)
                                        <div class="bg-emerald-600" style="height: {{ round($h['organik'] / $tot * 100) }}%"></div>
                                        <div class="bg-teal-400" style="height: {{ round($h['anorganik'] / $tot * 100) }}%"></div>
                                        <div class="bg-zinc-400" style="height: {{ round($h['residu'] / $tot * 100) }}%"></div>
                                    @endif
                                </div>
                                <span class="text-[11px] font-semibold text-zinc-600">{{ $h['tanggal']->translatedFormat('D') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Kolom Kanan: Prioritas Kunjungan & Ekspor --}}
            <div class="space-y-5 lg:col-span-5">
                <section class="kartu p-5 space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-zinc-900">Prioritas kunjungan</h2>
                        <a href="{{ route('admin.rumah.index') }}" class="text-xs font-semibold text-emerald-700">Semua KK</a>
                    </div>

                    @if($perluDikunjungi->isEmpty())
                        <div class="rounded-2xl bg-emerald-50/70 p-4 text-sm font-medium text-emerald-900">
                            Semua KK terpantau aktif memilah dan sudah mengisi pre-test.
                        </div>
                    @else
                        <ul class="divide-y divide-zinc-100 text-sm">
                            @foreach($perluDikunjungi as $k)
                                <li class="flex items-center justify-between gap-3 py-2.5">
                                    <div class="min-w-0 space-y-1">
                                        <a href="{{ route('admin.keluarga.show', $k) }}" class="font-bold text-zinc-900 hover:text-emerald-700 truncate block">
                                            {{ $k->kode }} · {{ $k->nama_kk }}
                                        </a>
                                        <div class="flex flex-wrap gap-1">
                                            @if(!$k->pretest)
                                                <span class="badge bg-emerald-50 text-emerald-800">Belum pre-test</span>
                                            @endif
                                            @if($k->statusPilahTerkini() === null)
                                                <span class="badge bg-zinc-100 text-zinc-700">Belum lapor</span>
                                            @elseif($k->statusPilahTerkini() === 'tidak')
                                                <span class="badge bg-rose-100 text-rose-800">Belum pilah</span>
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

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                        <a href="{{ route('admin.ekspor', 'keluarga') }}" class="btn-kedua btn-kecil">CSV Data KK</a>
                        <a href="{{ route('admin.ekspor', 'laporan') }}" class="btn-kedua btn-kecil">CSV Laporan</a>
                        <a href="{{ route('admin.ekspor', 'kuesioner') }}" class="btn-kedua btn-kecil">CSV Survei</a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-layout>
