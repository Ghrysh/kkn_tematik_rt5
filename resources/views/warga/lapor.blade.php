<x-layout judul="Lapor Sampah" navigasi="warga">
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-900 text-balance">Lapor sampah harian</h1>
            <p class="mt-1 text-sm text-zinc-600">{{ $keluarga->kode }} · {{ $keluarga->nama_kk }}</p>
        </div>

        <x-form-lapor :aksi="$aksi" :kembali="$kembali" :laporan="$laporan" :tanggal="$tanggal" :keluarga="$keluarga" />
    </div>
</x-layout>
