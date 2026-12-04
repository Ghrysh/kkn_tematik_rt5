<x-layout judul="Riwayat Laporan" navigasi="warga">
    <div class="space-y-5">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold text-zinc-900 text-balance">Riwayat laporan</h1>
            <a href="{{ route('warga.lapor') }}" class="btn-utama btn-kecil">Lapor baru</a>
        </div>

        @if($laporan->isEmpty())
            <div class="kartu p-6 text-center space-y-3">
                <p class="text-zinc-700">Belum ada laporan yang dikirim.</p>
                <a href="{{ route('warga.lapor') }}" class="btn-utama">Kirim laporan pertama</a>
            </div>
        @else
            <div class="kartu divide-y divide-zinc-200">
                @foreach($laporan as $l)
                    <a href="{{ route('warga.lapor', ['tanggal' => $l->tanggal->format('Y-m-d')]) }}"
                       class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-zinc-50 transition-colors duration-150">
                        <div>
                            <p class="font-medium text-zinc-900">{{ $l->tanggal->translatedFormat('l, j F Y') }}</p>
                            <p class="text-sm text-zinc-600">{{ $l->status_label }}</p>
                        </div>
                        <div class="text-right text-sm tabular-nums">
                            <p class="font-semibold text-zinc-900">{{ number_format($l->total_kg, 2, ',', '.') }} kg</p>
                            <p class="text-zinc-600">O {{ $l->organik_kg }} · A {{ $l->anorganik_kg }} · R {{ $l->residu_kg }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            {{ $laporan->links() }}
        @endif
    </div>
</x-layout>
