<div class="flex items-center justify-between gap-3 pt-1">
    <button
        type="button"
        x-show="slide > 0"
        x-cloak
        @click="kembali()"
        class="btn-kedua"
    >
        Sebelumnya
    </button>
    <div x-show="slide === 0"></div>

    <button
        type="button"
        x-show="slide < total - 1"
        @click="lanjut()"
        class="btn-utama min-w-36"
    >
        <span>Lanjut</span>
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
        </svg>
    </button>

    <form x-show="slide === total - 1" x-cloak method="POST" action="{{ route('warga.belajar.materi', $slug) }}">
        @csrf
        <button type="submit" class="btn-utama">
            <span>{{ $sudahPaham ? ($berikut ? 'Lanjut Materi Berikutnya' : 'Kembali ke Daftar') : 'Saya Paham & Selesai' }}</span>
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </button>
    </form>
</div>
