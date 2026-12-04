@props(['slug', 'judul', 'urutan', 'total', 'berikut', 'sudahPaham'])

<x-layout :judul="$judul" navigasi="warga">
    <article class="space-y-5">
        <div class="hero-hijau rounded-3xl p-5 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-xs font-semibold text-emerald-200 tabular-nums">
                <span>Materi {{ $urutan }} dari {{ $total }}</span>
                @if($sudahPaham)
                    <span class="rounded-full bg-white px-2.5 py-0.5 text-emerald-900">Sudah dibaca</span>
                @endif
            </div>
            <h1 class="text-2xl font-bold text-white text-balance">{{ $judul }}</h1>
        </div>

        <div class="kartu p-5 space-y-4 text-zinc-800 text-pretty leading-relaxed">
            {{ $slot }}
        </div>

        <form method="POST" action="{{ route('warga.belajar.materi', $slug) }}" class="space-y-2.5">
            @csrf
            <button type="submit" class="btn-utama w-full">
                @if($berikut)
                    Saya paham, lanjut materi berikutnya
                @else
                    Selesaikan semua materi
                @endif
            </button>
            <a href="{{ route('warga.belajar') }}" class="btn-kedua w-full">Kembali ke daftar materi</a>
        </form>
    </article>
</x-layout>
