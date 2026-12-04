<x-layout judul="Rekap Kuesioner" lebar="max-w-5xl" navigasi="admin">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-zinc-900 text-balance">Rekap kuesioner</h1>
                <p class="text-sm text-zinc-600 tabular-nums">
                    Pre-test: {{ $jumlahPre }} KK · Post-test: {{ $jumlahPost }} KK (skala 1–5)
                </p>
            </div>
            <a href="{{ route('admin.ekspor', 'kuesioner') }}" class="btn-kedua btn-kecil">Unduh CSV kuesioner</a>
        </div>

        @if($jumlahPre === 0 && $jumlahPost === 0)
            <div class="kartu p-8 text-center text-zinc-600">
                Belum ada warga yang mengisi kuesioner.
            </div>
        @else
            <div class="space-y-4">
                @foreach($bagian as $kode => $b)
                    <section class="kartu overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-200 bg-zinc-50 px-5 py-3">
                            <div>
                                <h2 class="font-semibold text-zinc-900">{{ $kode }}. {{ $b['judul'] }}</h2>
                                @if($b['terbalik'])
                                    <p class="text-xs text-zinc-600">Skor tinggi berarti kendala masih tinggi.</p>
                                @endif
                            </div>
                            <div class="flex gap-4 text-sm tabular-nums">
                                <span>Pre: <strong>{{ $b['pre'] !== null ? number_format($b['pre'], 2, ',', '.') : '-' }}</strong></span>
                                <span>Post: <strong>{{ $b['post'] !== null ? number_format($b['post'], 2, ',', '.') : '-' }}</strong></span>
                            </div>
                        </div>

                        <div class="divide-y divide-zinc-100">
                            @foreach($b['soal'] as $no => $s)
                                <div class="flex items-start justify-between gap-4 px-5 py-3 text-sm">
                                    <p class="text-zinc-800 text-pretty"><span class="tabular-nums text-zinc-500">{{ $no }}.</span> {{ $s['teks'] }}</p>
                                    <div class="flex shrink-0 gap-4 tabular-nums text-zinc-700">
                                        <span class="w-10 text-right">{{ $s['pre'] !== null ? number_format($s['pre'], 2, ',', '.') : '-' }}</span>
                                        <span class="w-10 text-right font-medium text-zinc-900">{{ $s['post'] !== null ? number_format($s['post'], 2, ',', '.') : '-' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            @if($terbuka->isNotEmpty())
                <section class="kartu p-5 space-y-4">
                    <h2 class="text-lg font-semibold text-zinc-900">Masukan dan harapan warga</h2>
                    <div class="divide-y divide-zinc-200">
                        @foreach($terbuka as $k)
                            <div class="py-3 first:pt-0 last:pb-0 text-sm space-y-1">
                                <p class="font-medium text-zinc-900">
                                    {{ $k->keluarga->kode }} · {{ $k->nama_responden }} ({{ $k->jenis === 'pre' ? 'Pre-test' : 'Post-test' }})
                                </p>
                                @if($k->jawaban_fasilitas)
                                    <p class="text-zinc-700"><span class="text-zinc-500">Kebutuhan fasilitas:</span> {{ $k->jawaban_fasilitas }}</p>
                                @endif
                                @if($k->jawaban_harapan)
                                    <p class="text-zinc-700"><span class="text-zinc-500">Harapan:</span> {{ $k->jawaban_harapan }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-layout>
