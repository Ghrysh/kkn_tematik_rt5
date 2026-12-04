@php $w = config('pilah.wilayah'); @endphp
<x-layout judul="Kartu QR Warga RT {{ $w['rt'] }}" lebar="max-w-5xl" navigasi="admin">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
            <div>
                <h1 class="text-2xl font-semibold text-zinc-900 text-balance">Kartu akses warga</h1>
                <p class="text-sm text-zinc-600 tabular-nums">{{ $daftar->count() }} kartu siap dicetak</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.rumah.index') }}" class="btn-kedua btn-kecil">Kembali</a>
                <button type="button" onclick="window.print()" class="btn-utama btn-kecil">Cetak kartu</button>
            </div>
        </div>

        @if($daftar->isEmpty())
            <div class="kartu p-8 text-center space-y-3">
                <p class="text-zinc-600">Belum ada data KK. Tambahkan rumah dan KK terlebih dahulu.</p>
                <a href="{{ route('admin.rumah.create') }}" class="btn-utama btn-kecil">Tambah rumah</a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 print:grid-cols-2 print:gap-3">
                @foreach($daftar as $k)
                    <article class="kartu overflow-hidden break-inside-avoid print:border-zinc-400 print:shadow-none">
                        <div class="flex items-center justify-between bg-emerald-800 px-4 py-2 text-xs font-medium text-white print:bg-emerald-800">
                            <span>Pilah Sampah RT {{ $w['rt'] }} / RW {{ $w['rw'] }}</span>
                            <span class="tabular-nums text-emerald-100">{{ $k->kode }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4 p-4">
                            <div class="min-w-0 space-y-1.5">
                                <h2 class="text-base font-semibold text-zinc-900 truncate">{{ $k->nama_kk }}</h2>
                                <p class="text-xs text-zinc-600">{{ $k->alamat }}</p>
                                <dl class="flex gap-5 pt-1 text-sm tabular-nums">
                                    <div>
                                        <dt class="text-xs text-zinc-500">Kode</dt>
                                        <dd class="font-semibold text-zinc-900">{{ $k->kode }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-zinc-500">PIN</dt>
                                        <dd class="font-semibold text-zinc-900">{{ $k->pin }}</dd>
                                    </div>
                                </dl>
                                <p class="text-xs text-zinc-500">Pindai QR atau masuk pakai kode dan PIN.</p>
                            </div>
                            <div class="shrink-0 rounded-xl border border-zinc-200 bg-white p-1.5">
                                {!! $qr[$k->id] !!}
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
