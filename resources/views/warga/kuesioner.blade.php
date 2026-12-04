<x-layout judul="Kuesioner Warga" navigasi="warga">
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-900 text-balance">
                {{ $jenis === 'pre' ? 'Kuesioner awal' : 'Kuesioner akhir' }}
            </h1>
            <p class="mt-1 text-sm text-zinc-600 text-pretty">
                Jawab sesuai kondisi keluarga Anda. Data ini hanya dipakai untuk kegiatan KKN RT {{ config('pilah.wilayah.rt') }}.
            </p>
        </div>

        <x-form-kuesioner :aksi="$aksi" :kembali="$kembali" :keluarga="$keluarga" :jenis="$jenis" :isian="$isian" />
    </div>
</x-layout>
