{{-- Navigasi Atas --}}
<div class="flex items-center justify-between gap-3">
    <a href="{{ route('warga.belajar') }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-xl bg-white px-3 text-xs font-bold text-zinc-700 ring-1 ring-zinc-200 hover:bg-zinc-50">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
        </svg>
        <span>Daftar Materi</span>
    </a>
    <span class="badge bg-emerald-100 text-emerald-800 tabular-nums">Materi {{ $urutan }} / {{ $total }}</span>
</div>

{{-- Header Gradasi Hijau + Kang Pilah + Tombol Voice-Over Dinamis --}}
<section class="hero-hijau rounded-3xl p-5 shadow-md shadow-emerald-950/15 space-y-3.5">
    <div class="flex items-center gap-3.5">
        <x-maskot ukuran="sm" suasana="ramah" />
        <div class="min-w-0 flex-1">
            <h1 class="text-lg sm:text-xl font-extrabold text-white leading-snug text-balance">{{ $judul }}</h1>
            <p class="mt-0.5 text-xs text-emerald-100 tabular-nums">
                Halaman <span x-text="slide + 1"></span> dari <span x-text="total"></span> · Sentuh tombol suara untuk mendengarkan
            </p>
        </div>
    </div>

    <div class="flex items-center justify-between gap-3 pt-1">
        <button
            type="button"
            x-show="$store.audio.dukunganSuara"
            @click="bacaSlide()"
            class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/25 backdrop-blur-xs transition hover:bg-white/25 active:scale-95"
        >
            <span x-show="!($store.audio.sedangBicara && $store.audio.idAktif === 'slide-' + slide)" class="inline-flex items-center gap-1.5">
                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8.5a5 5 0 010 7M18.5 6a8.5 8.5 0 010 12"/>
                </svg>
                <span>Dengarkan Halaman Ini</span>
            </span>
            <span x-show="$store.audio.sedangBicara && $store.audio.idAktif === 'slide-' + slide" x-cloak class="inline-flex items-center gap-1.5">
                <span class="flex h-3.5 items-end gap-0.5" aria-hidden="true">
                    <span class="bar-suara-1 h-full w-1 rounded-full bg-white"></span>
                    <span class="bar-suara-2 h-full w-1 rounded-full bg-white"></span>
                    <span class="bar-suara-3 h-full w-1 rounded-full bg-white"></span>
                </span>
                <span>Hentikan Suara</span>
            </span>
        </button>

        <div class="flex items-center gap-1.5">
            <template x-for="i in total" :key="i">
                <button
                    type="button"
                    @click="keSlide(i - 1)"
                    :aria-label="'Ke halaman ' + i"
                    class="h-2 rounded-full transition-all duration-200"
                    :class="slide === (i - 1) ? 'w-6 bg-white' : 'w-2 bg-white/40 hover:bg-white/60'"
                ></button>
            </template>
        </div>
    </div>
</section>
