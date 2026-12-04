@php
    $persen = count($materi) ? round(count($dibaca) / count($materi) * 100) : 0;
    $tema = [
        'jenis-sampah' => ['warna' => 'bg-emerald-100 text-emerald-700', 'ringkasan' => 'Kenali beda organik, anorganik, dan residu'],
        'cara-memilah' => ['warna' => 'bg-teal-100 text-teal-800', 'ringkasan' => 'Trik praktis menyiapkan 3 wadah di dapur'],
        'olah-organik' => ['warna' => 'bg-lime-100 text-lime-800', 'ringkasan' => 'Kompos rumahan & Eco Enzym anti bau'],
        'bank-sampah' => ['warna' => 'bg-emerald-50 text-emerald-800', 'ringkasan' => 'Ubah botol plastik & kardus jadi tabungan'],
        'b3-residu' => ['warna' => 'bg-zinc-100 text-zinc-700', 'ringkasan' => 'Penanganan baterai, obat bekas, dan popok'],
    ];
@endphp
<x-layout judul="Pojok Edukasi Sampah" navigasi="warga">
    <div class="space-y-5">
        <div class="hero-hijau rounded-3xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-emerald-200">Pojok Edukasi Warga</p>
                    <h1 class="text-xl font-bold text-white">Panduan Pilah Sampah</h1>
                </div>
                <span class="rounded-2xl bg-white/15 px-3 py-1.5 text-sm font-bold text-white tabular-nums">
                    {{ count($dibaca) }}/{{ count($materi) }}
                </span>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-emerald-950/40">
                <div class="h-full rounded-full bg-white transition-[width] duration-200" style="width: {{ $persen }}%"></div>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($materi as $slug => $judul)
                @php
                    $sudah = in_array($slug, $dibaca, true);
                    $info = $tema[$slug] ?? ['warna' => 'bg-emerald-100 text-emerald-700', 'ringkasan' => 'Panduan singkat rumah tangga'];
                @endphp
                <a href="{{ route('warga.belajar.materi', $slug) }}"
                   class="kartu-aksi flex items-center justify-between gap-3.5 p-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl font-bold {{ $info['warna'] }} tabular-nums">
                            {{ $loop->iteration }}
                        </span>
                        <div class="min-w-0">
                            <p class="font-bold text-zinc-900 truncate">{{ $judul }}</p>
                            <p class="text-xs text-zinc-600 truncate">{{ $info['ringkasan'] }}</p>
                        </div>
                    </div>

                    @if($sudah)
                        <span class="badge shrink-0 bg-emerald-100 text-emerald-800">Selesai</span>
                    @else
                        <span class="badge shrink-0 bg-zinc-100 text-zinc-700">1 mnt</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</x-layout>
