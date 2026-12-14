@props([
    'judul' => 'Sampah Tuntas RW 04',
    'lebar' => 'max-w-lg',
    'navigasi' => null,
])
<!DOCTYPE html>
<html lang="id" class="h-full text-[#14201b] antialiased print:bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#e9f0ec">
    <title>{{ $judul }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex flex-col">
    @if($navigasi === 'warga')
        @isset($keluarga)
            <script>
                try { localStorage.setItem('pilah_device_token', @js($keluarga->login_token)); } catch {}
            </script>
        @endisset
    @elseif($navigasi === 'admin')
        @php
            $menuAdmin = [
                ['route' => 'admin.dashboard', 'pola' => 'admin.dashboard', 'label' => 'Ringkasan', 'ikon' => '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>'],
                ['route' => 'admin.rumah.index', 'pola' => 'admin.rumah.*|admin.keluarga.*', 'label' => 'Warga', 'ikon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
                ['route' => 'admin.kuesioner', 'pola' => 'admin.kuesioner', 'label' => 'Kuesioner', 'ikon' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
            ];
        @endphp
    @endif

    {{-- Notifikasi Toast Melayang di Layer Paling Atas (z-60) --}}
    <x-pesan />

    <main class="mx-auto w-full {{ $lebar }} flex-1 px-4 py-5 {{ $navigasi ? 'pb-28' : 'sm:py-8' }} print:p-0">
        {{ $slot }}
    </main>

    @if($navigasi === 'warga')
        {{-- Liquid Glass Floating Bottom Dock Warga --}}
        <nav aria-label="Navigasi warga" class="fixed inset-x-0 bottom-0 z-30 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-1 pointer-events-none print:hidden">
            <div class="pointer-events-auto mx-auto grid max-w-lg grid-cols-4 items-center gap-1 rounded-[1.5rem] border border-white/80 bg-white/70 p-1.5 backdrop-blur-2xl"
                 style="box-shadow: inset 0 1px 0 rgba(255,255,255,0.95), 0 12px 32px rgba(17,56,42,0.10);">
                @foreach([
                    ['route' => 'warga.beranda', 'pola' => 'warga.beranda', 'label' => 'Beranda', 'ikon' => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>'],
                    ['route' => 'warga.belajar', 'pola' => 'warga.belajar*', 'label' => 'Belajar', 'ikon' => '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>'],
                    ['route' => 'warga.permainan', 'pola' => 'warga.permainan*', 'label' => 'Main Pilah', 'ikon' => '<rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4"/><path d="M8 10v4"/><circle cx="15" cy="13" r="1"/><circle cx="18" cy="11" r="1"/>'],
                    ['route' => ['warga.kuesioner', 'pre'], 'pola' => 'warga.kuesioner', 'label' => 'Kuesioner', 'ikon' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
                ] as $nav)
                    @php
                        $aktif = request()->routeIs($nav['pola']);
                        $href = is_array($nav['route']) ? route($nav['route'][0], $nav['route'][1]) : route($nav['route']);
                    @endphp
                    <a href="{{ $href }}"
                       class="flex min-h-13 flex-col items-center justify-center gap-0.5 rounded-2xl text-[11px] font-bold transition-all duration-150 {{ $aktif ? 'bg-[#156147]/12 text-[#11503a] ring-1 ring-[#156147]/20' : 'text-[#5a6f66] hover:bg-white/60 hover:text-[#14201b]' }}">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $aktif ? '2.3' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                            {!! $nav['ikon'] !!}
                        </svg>
                        <span>{{ $nav['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>
    @elseif($navigasi === 'admin')
        {{-- Liquid Glass Floating Bottom Dock Mahasiswa --}}
        <nav aria-label="Navigasi petugas" class="fixed inset-x-0 bottom-0 z-30 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-1 pointer-events-none print:hidden">
            <div class="pointer-events-auto mx-auto grid max-w-lg grid-cols-4 items-center gap-1 rounded-[1.5rem] border border-white/80 bg-white/70 p-1.5 backdrop-blur-2xl"
                 style="box-shadow: inset 0 1px 0 rgba(255,255,255,0.95), 0 12px 32px rgba(17,56,42,0.10);">
                @foreach($menuAdmin as $m)
                    @php $aktif = request()->routeIs(explode('|', $m['pola'])); @endphp
                    <a href="{{ route($m['route']) }}"
                       class="flex min-h-13 flex-col items-center justify-center gap-0.5 rounded-2xl text-[11px] font-bold transition-all duration-150 {{ $aktif ? 'bg-[#156147]/12 text-[#11503a] ring-1 ring-[#156147]/20' : 'text-[#5a6f66] hover:bg-white/60 hover:text-[#14201b]' }}">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $aktif ? '2.3' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round">
                            {!! $m['ikon'] !!}
                        </svg>
                        <span>{{ $m['label'] }}</span>
                    </a>
                @endforeach
                <form method="POST" action="{{ route('admin.keluar') }}" class="flex">
                    @csrf
                    <button type="submit" class="flex min-h-13 w-full cursor-pointer flex-col items-center justify-center gap-0.5 rounded-2xl text-[11px] font-bold text-[#5a6f66] transition-all duration-150 hover:bg-white/60 hover:text-rose-700">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    @endif
</body>
</html>
