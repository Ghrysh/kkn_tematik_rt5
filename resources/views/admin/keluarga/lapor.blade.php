<x-layout :judul="'Catat Sampah · '.$k->nama_kk" lebar="max-w-lg" navigasi="admin">
    <div class="space-y-5">
        <div>
            <p class="text-sm text-zinc-600">{{ $k->kode }} · {{ $k->nama_kk }}</p>
            <h1 class="text-2xl font-semibold text-zinc-900 text-balance">Catat laporan sampah</h1>
        </div>

        <x-form-lapor :aksi="$aksi" :kembali="$kembali" :laporan="$laporan" :tanggal="$tanggal" :keluarga="$k" />
    </div>
</x-layout>
