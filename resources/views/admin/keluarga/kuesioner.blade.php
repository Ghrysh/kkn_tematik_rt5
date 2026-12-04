<x-layout :judul="'Kuesioner · '.$k->nama_kk" lebar="max-w-2xl" navigasi="admin">
    <div class="space-y-5">
        <div>
            <p class="text-sm text-zinc-600">{{ $k->kode }} · {{ $k->nama_kk }}</p>
            <h1 class="text-2xl font-semibold text-zinc-900 text-balance">
                {{ $jenis === 'pre' ? 'Kuesioner awal' : 'Kuesioner akhir' }}
            </h1>
        </div>

        <x-form-kuesioner :aksi="$aksi" :kembali="$kembali" :keluarga="$k" :jenis="$jenis" :isian="$isian" />
    </div>
</x-layout>
