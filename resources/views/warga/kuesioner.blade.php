<x-layout judul="Kuesioner Warga — RW 04 Nyengseret" navigasi="warga">
    <div class="space-y-5">
        <div class="hero-hijau rounded-3xl p-5 shadow-sm">
            <div class="flex items-center gap-3.5">
                <x-maskot ukuran="sm" suasana="ramah" />
                <div class="min-w-0 flex-1">
                    <span class="text-[11px] font-semibold text-emerald-200">KKN Tematik RW {{ config('pilah.wilayah.rw') }} {{ config('pilah.wilayah.kelurahan') }}</span>
                    <h1 class="text-xl font-extrabold text-white text-balance">
                        {{ $jenis === 'pre' ? 'Kuesioner Awal (Pre-test)' : 'Kuesioner Akhir (Post-test)' }}
                    </h1>
                    <p class="mt-0.5 text-xs text-emerald-100 text-pretty">
                        Jawab sesuai kondisi keluarga Anda. Anda juga bisa menekan tombol speaker untuk mendengarkan pertanyaan.
                    </p>
                </div>
            </div>
        </div>

        <x-form-kuesioner :aksi="$aksi" :kembali="$kembali" :keluarga="$keluarga" :jenis="$jenis" :isian="$isian" />
    </div>
</x-layout>
