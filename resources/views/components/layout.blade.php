@props([
    'judul' => 'Pilah Sampah RT 05',
    'lebar' => 'max-w-lg',
    'navigasi' => null,
])
<!DOCTYPE html>
<html lang="id" class="h-full bg-[#EDF3F0] text-zinc-900 antialiased print:bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#065f46">
    <title>{{ $judul }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex flex-col">
    @if($navigasi === 'warga')
        <header class="sticky top-0 z-30 border-b border-emerald-900/15 bg-emerald-800 text-white print:hidden">
            <div class="mx-auto flex max-w-lg items-center justify-between gap-4 px-4 py-3">
                <a href="{{ route('warga.beranda') }}" class="flex items-center gap-2.5 font-bold tracking-tight text-white">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-white text-emerald-800 shadow-xs">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold">Sampah Tuntas</span>
                        <span class="block text-[11px] font-medium text-emerald-200">RT {{ config('pilah.wilayah.rt') }} · Kel. {{ config('pilah.wilayah.kelurahan') }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('keluar') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-9 items-center gap-1.5 rounded-xl bg-emerald-900/50 px-3 text-xs font-semibold text-emerald-100 hover:bg-emerald-900/80 hover:text-white transition-colors duration-150">
                        Keluar
                    </button>
                </form>
            </div>
        </header>
    @elseif($navigasi === 'admin')
        @php
            $menuAdmin = [
                ['route' => 'admin.dashboard', 'pola' => 'admin.dashboard', 'label' => 'Ringkasan', 'ikon' => '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>'],
                ['route' => 'admin.rumah.index', 'pola' => 'admin.rumah.*|admin.keluarga.*', 'label' => 'Warga', 'ikon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
                ['route' => 'admin.laporan', 'pola' => 'admin.laporan*', 'label' => 'Laporan', 'ikon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/>'],
                ['route' => 'admin.kuesioner', 'pola' => 'admin.kuesioner', 'label' => 'Kuesioner', 'ikon' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
                ['route' => 'admin.kartu', 'pola' => 'admin.kartu', 'label' => 'Kartu QR', 'ikon' => '<rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>'],
            ];
        @endphp
        <header class="sticky top-0 z-30 border-b border-emerald-900/15 bg-emerald-800 text-white print:hidden">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-bold text-white">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-white text-emerald-800 shadow-xs">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold">Monitoring RT {{ config('pilah.wilayah.rt') }}</span>
                        <span class="block text-[11px] font-medium text-emerald-200">KKN Tematik Unpas · RW {{ config('pilah.wilayah.rw') }}</span>
                    </span>
                </a>

                <div class="flex items-center gap-1.5">
                    <nav aria-label="Menu utama" class="hidden md:flex items-center gap-1">
                        @foreach($menuAdmin as $m)
                            @php $aktif = request()->routeIs(explode('|', $m['pola'])); @endphp
                            <a href="{{ route($m['route']) }}"
                               class="inline-flex min-h-10 items-center gap-1.5 rounded-xl px-3.5 text-sm font-semibold transition-colors duration-150 {{ $aktif ? 'bg-white text-emerald-900 shadow-2xs' : 'text-emerald-100 hover:bg-emerald-700/70 hover:text-white' }}">
                                {{ $m['label'] }}
                            </a>
                        @endforeach
                    </nav>
                    <form method="POST" action="{{ route('admin.keluar') }}">
                        @csrf
                        <button type="submit" class="inline-flex min-h-9 items-center rounded-xl bg-emerald-900/50 px-3 text-xs font-semibold text-emerald-100 hover:bg-emerald-900/80 hover:text-white transition-colors duration-150">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>
    @endif

    <main class="mx-auto w-full {{ $lebar }} flex-1 px-4 py-6 {{ $navigasi === 'warga' ? 'pb-28' : ($navigasi === 'admin' ? 'pb-24 md:py-8' : 'sm:py-8') }} print:p-0">
        <x-pesan />
        {{ $slot }}
    </main>

    @if($navigasi === 'warga')
        <nav aria-label="Navigasi warga" class="fixed inset-x-0 bottom-0 z-30 border-t border-zinc-200/90 bg-white/95 backdrop-blur-md pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgb(0,0,0,0.05)] print:hidden">
            <div class="mx-auto grid max-w-lg grid-cols-5 items-end px-2">
                <a href="{{ route('warga.beranda') }}"
                   class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold transition-colors duration-150 {{ request()->routeIs('warga.beranda') ? 'text-emerald-700' : 'text-zinc-500 hover:text-zinc-800' }}">
                    <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('warga.beranda') ? '2.4' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('warga.kuesioner', 'pre') }}"
                   class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold transition-colors duration-150 {{ request()->routeIs('warga.kuesioner') ? 'text-emerald-700' : 'text-zinc-500 hover:text-zinc-800' }}">
                    <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('warga.kuesioner') ? '2.4' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    <span>Survei</span>
                </a>

                {{-- Tombol tengah melayang (Lapor) --}}
                <a href="{{ route('warga.lapor') }}"
                   class="group flex flex-col items-center justify-end pb-1.5">
                    <span class="-mt-5 flex size-13 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-md shadow-emerald-900/25 ring-4 ring-white transition-transform duration-150 group-active:scale-95 {{ request()->routeIs('warga.lapor') ? 'bg-emerald-700' : '' }}">
                        <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14"/><path d="M5 12h14"/>
                        </svg>
                    </span>
                    <span class="mt-1 text-[11px] font-bold {{ request()->routeIs('warga.lapor') ? 'text-emerald-700' : 'text-zinc-700' }}">Lapor</span>
                </a>

                <a href="{{ route('warga.belajar') }}"
                   class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold transition-colors duration-150 {{ request()->routeIs('warga.belajar*') ? 'text-emerald-700' : 'text-zinc-500 hover:text-zinc-800' }}">
                    <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('warga.belajar*') ? '2.4' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                    </svg>
                    <span>Panduan</span>
                </a>

                <a href="{{ route('warga.riwayat') }}"
                   class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold transition-colors duration-150 {{ request()->routeIs('warga.riwayat') ? 'text-emerald-700' : 'text-zinc-500 hover:text-zinc-800' }}">
                    <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('warga.riwayat') ? '2.4' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>
                    </svg>
                    <span>Riwayat</span>
                </a>
            </div>
        </nav>
    @elseif($navigasi === 'admin')
        <nav aria-label="Navigasi petugas" class="fixed inset-x-0 bottom-0 z-30 border-t border-zinc-200/90 bg-white/95 backdrop-blur-md pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgb(0,0,0,0.05)] md:hidden print:hidden">
            <div class="grid grid-cols-5">
                @foreach($menuAdmin as $m)
                    @php $aktif = request()->routeIs(explode('|', $m['pola'])); @endphp
                    <a href="{{ route($m['route']) }}"
                       class="relative flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold transition-colors duration-150 {{ $aktif ? 'text-emerald-700' : 'text-zinc-500 hover:text-zinc-800' }}">
                        @if($aktif)
                            <span class="absolute top-0 h-0.5 w-8 rounded-b-full bg-emerald-600"></span>
                        @endif
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $aktif ? '2.4' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                            {!! $m['ikon'] !!}
                        </svg>
                        <span>{{ $m['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>
    @endif
</body>
</html>
