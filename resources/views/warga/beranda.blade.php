@php
    $persenMateri = $jumlahMateri ? round($keluarga->jumlahMateriDibaca() / $jumlahMateri * 100) : 0;
@endphp
<x-layout judul="Beranda Warga" navigasi="warga">
    {{-- Hero Sapaan & Jejak 7 Hari --}}
    <div class="hero-hijau -mx-4 -mt-6 rounded-b-[2rem] px-5 pt-4 pb-16 shadow-sm">
        <div class="space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-50 tabular-nums">
                        {{ $keluarga->kode }} · PIN {{ $keluarga->pin }}
                    </span>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-white text-balance">
                        Halo, {{ $keluarga->nama_kk }}
                    </h1>
                    <p class="text-xs text-emerald-100">Rumah No. {{ $keluarga->rumah->nomor_rumah }} · {{ $keluarga->alamat }}</p>
                </div>

                <div class="shrink-0 rounded-2xl bg-white/15 px-3 py-2 text-right backdrop-blur-xs tabular-nums">
                    <p class="text-[11px] text-emerald-100">Terpilah</p>
                    <p class="text-base font-bold text-white">{{ number_format($totalTerpilahKg, 1, ',', '.') }} kg</p>
                </div>
            </div>

            {{-- Kalender Check-in 7 Hari Terakhir --}}
            <div class="rounded-2xl bg-emerald-950/35 p-3.5 backdrop-blur-xs">
                <div class="mb-2.5 flex items-center justify-between text-xs">
                    <span class="font-medium text-emerald-100">Jejak lapor 7 hari terakhir</span>
                    <span class="font-bold text-emerald-200 tabular-nums">{{ $hariLapor7 }}/7 hari</span>
                </div>
                <div class="grid grid-cols-7 gap-1.5 text-center">
                    @foreach($jejak7Hari as $j)
                        <a href="{{ route('warga.lapor', ['tanggal' => $j['tanggal']->format('Y-m-d')]) }}"
                           class="flex flex-col items-center gap-1 rounded-xl py-1.5 transition-colors {{ $j['hariIni'] ? 'bg-white/15 ring-1 ring-white/50' : 'hover:bg-white/10' }}">
                            <span class="text-[10px] font-medium text-emerald-100">{{ $j['hari'] }}</span>
                            @if($j['lapor'])
                                <span class="flex size-7 items-center justify-center rounded-full bg-white text-emerald-800 shadow-2xs">
                                    <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5"/>
                                    </svg>
                                </span>
                            @else
                                <span class="flex size-7 items-center justify-center rounded-full bg-emerald-950/50 text-xs font-semibold text-emerald-100 tabular-nums">
                                    {{ $j['angka'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="relative -mt-9 space-y-5">
        {{-- Kartu Utama Laporan Hari Ini --}}
        <section class="kartu p-5 shadow-md space-y-4">
            @if($laporanHariIni)
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                            <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-emerald-700">Laporan hari ini selesai</p>
                            <h2 class="text-lg font-bold text-zinc-900">{{ $laporanHariIni->status_label }}</h2>
                        </div>
                    </div>
                    <span class="rounded-xl bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-800 tabular-nums">
                        {{ number_format($laporanHariIni->total_kg, 2, ',', '.') }} kg
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center text-xs tabular-nums">
                    <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/70 p-2.5">
                        <p class="font-medium text-emerald-900">Organik</p>
                        <p class="mt-0.5 text-sm font-bold text-emerald-950">{{ $laporanHariIni->organik_kg }} kg</p>
                    </div>
                    <div class="rounded-xl border border-teal-200/80 bg-teal-50/70 p-2.5">
                        <p class="font-medium text-teal-900">Anorganik</p>
                        <p class="mt-0.5 text-sm font-bold text-teal-950">{{ $laporanHariIni->anorganik_kg }} kg</p>
                    </div>
                    <div class="rounded-xl border border-zinc-200 bg-zinc-100/80 p-2.5">
                        <p class="font-medium text-zinc-700">Residu</p>
                        <p class="mt-0.5 text-sm font-bold text-zinc-900">{{ $laporanHariIni->residu_kg }} kg</p>
                    </div>
                </div>

                <a href="{{ route('warga.lapor') }}" class="btn-kedua w-full">Perbarui laporan hari ini</a>
            @else
                <div class="flex items-start gap-3.5">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-800">
                        <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>
                        </svg>
                    </span>
                    <div class="space-y-1">
                        <h2 class="text-lg font-bold text-zinc-900">Sudah pilah sampah hari ini?</h2>
                        <p class="text-sm text-zinc-600 text-pretty">
                            Catat hasil pilah sampah dapur hari ini, cukup pilih ukuran kantong tanpa perlu timbangan.
                        </p>
                    </div>
                </div>
                <a href="{{ route('warga.lapor') }}" class="btn-utama w-full">Catat Sampah Hari Ini</a>
            @endif
        </section>

        {{-- Kartu Misi & Panduan --}}
        <section aria-label="Kegiatan warga" class="grid grid-cols-2 gap-3">
            <a href="{{ route('warga.kuesioner', 'pre') }}" class="kartu-aksi flex flex-col justify-between gap-3 p-4">
                <div class="flex items-center justify-between">
                    <span class="flex size-11 items-center justify-center rounded-2xl {{ $keluarga->pretest ? 'bg-emerald-100 text-emerald-700' : 'bg-emerald-50 text-emerald-800' }}">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </span>
                    <span class="badge {{ $keluarga->pretest ? 'bg-emerald-100 text-emerald-800' : 'bg-emerald-700 text-white' }}">
                        {{ $keluarga->pretest ? 'Selesai' : 'Isi' }}
                    </span>
                </div>
                <div>
                    <p class="font-bold text-zinc-900">Kuesioner Awal</p>
                    <p class="mt-0.5 text-xs text-zinc-600">{{ $keluarga->pretest ? 'Terima kasih sudah mengisi' : 'Survei pemahaman awal' }}</p>
                </div>
            </a>

            <a href="{{ route('warga.belajar') }}" class="kartu-aksi flex flex-col justify-between gap-3 p-4">
                <div class="flex items-center justify-between">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-teal-50 text-teal-800">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                        </svg>
                    </span>
                    <span class="badge bg-emerald-50 text-emerald-800 tabular-nums">{{ $keluarga->jumlahMateriDibaca() }}/{{ $jumlahMateri }}</span>
                </div>
                <div class="space-y-1.5">
                    <p class="font-bold text-zinc-900">Pojok Edukasi</p>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-100">
                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ $persenMateri }}%"></div>
                    </div>
                </div>
            </a>

            @if($posttestDibuka)
                <a href="{{ route('warga.kuesioner', 'post') }}" class="kartu-aksi col-span-2 flex items-center justify-between gap-3 p-4">
                    <div class="flex items-center gap-3.5">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-800">
                            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/>
                            </svg>
                        </span>
                        <div>
                            <p class="font-bold text-zinc-900">Kuesioner Akhir Dibuka</p>
                            <p class="text-xs text-zinc-600">{{ $keluarga->posttest ? 'Jawaban akhir sudah tersimpan' : 'Bantu kami mengevaluasi kegiatan KKN di RT 05' }}</p>
                        </div>
                    </div>
                    <span class="badge {{ $keluarga->posttest ? 'bg-emerald-100 text-emerald-800' : 'bg-emerald-700 text-white' }}">
                        {{ $keluarga->posttest ? 'Selesai' : 'Isi' }}
                    </span>
                </a>
            @endif
        </section>

        {{-- Riwayat Singkat --}}
        @if($laporanTerbaru->isNotEmpty())
            <section class="kartu overflow-hidden">
                <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-3.5">
                    <h2 class="font-bold text-zinc-900">Catatan terakhir</h2>
                    <a href="{{ route('warga.riwayat') }}" class="text-xs font-semibold text-emerald-700">Lihat semua</a>
                </div>
                <div class="divide-y divide-zinc-100">
                    @foreach($laporanTerbaru->take(3) as $l)
                        <a href="{{ route('warga.lapor', ['tanggal' => $l->tanggal->format('Y-m-d')]) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors duration-150">
                            <div class="flex items-center gap-3">
                                <span class="size-2.5 rounded-full {{ $l->status_pilah === 'ya' ? 'bg-emerald-600' : ($l->status_pilah === 'sebagian' ? 'bg-teal-500' : 'bg-zinc-400') }}"></span>
                                <div>
                                    <p class="text-sm font-semibold text-zinc-900">{{ $l->tanggal->translatedFormat('l, j F') }}</p>
                                    <p class="text-xs text-zinc-500">{{ $l->status_label }}</p>
                                </div>
                            </div>
                            <span class="rounded-lg bg-zinc-100 px-2.5 py-1 text-xs font-bold text-zinc-800 tabular-nums">{{ number_format($l->total_kg, 2, ',', '.') }} kg</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
