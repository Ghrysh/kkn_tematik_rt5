<x-layout judul="Belajar Pilah Sampah — RW 04 Nyengseret" navigasi="warga">
    @php
        $jumlahTotal = count($materi);
        $jumlahSelesai = count($dibaca);
        $persen = $jumlahTotal > 0 ? round(($jumlahSelesai / $jumlahTotal) * 100) : 0;
        $ringkas = [
            'jenis-sampah' => 'Kenali beda Organik, Anorganik, B3, dan Residu lewat kartu interaktif.',
            'cara-memilah' => 'Langkah praktis menyiapkan wadah pilah di dapur tanpa ribet.',
            'olah-organik' => 'Ubah sisa dapur jadi kompos, biopori, atau eco-enzyme bermanfaat.',
            'bank-sampah' => 'Plastik, kertas, dan kaleng bersih bisa ditabung jadi nilai ekonomi.',
            'b3-residu' => 'Cara aman menyimpan baterai, lampu rusak, dan meminimalkan residu.',
        ];
    @endphp

    <div class="space-y-5">
        {{-- Header Gradasi Hijau + Maskot + Voice-Over --}}
        <section class="hero-hijau rounded-3xl p-5 shadow-md shadow-emerald-950/15 anim-muncul">
            <div class="flex items-center gap-3.5">
                <x-maskot ukuran="md" :suasana="$jumlahSelesai >= $jumlahTotal ? 'senang' : 'ramah'" />
                <div class="min-w-0 flex-1 space-y-1.5">
                    <span class="text-[11px] font-semibold text-emerald-200">Edukasi Interaktif · Suara &amp; Visual</span>
                    <h1 class="text-xl font-extrabold text-white">Belajar Bareng Kang Pilah</h1>
                    <p class="text-xs text-emerald-100 leading-relaxed">
                        Setiap materi singkat hanya 2 menit, bisa didengarkan lewat suara, dan penuh contoh sehari-hari.
                    </p>
                    <div class="pt-1">
                        <x-tombol-suara
                            id="intro-belajar"
                            :terang="true"
                            :audio="asset('audio/intro-belajar.mp3')"
                            label="Dengarkan panduan"
                            teks="Selamat datang di kelas belajar memilah sampah RW 4 Nyengseret!"
                        />
                    </div>
                </div>
            </div>

            <div class="mt-4 rounded-2xl bg-emerald-950/30 p-3 ring-1 ring-white/15">
                <div class="flex items-center justify-between text-xs font-semibold text-emerald-100">
                    <span>Kemajuan Belajar</span>
                    <span class="tabular-nums text-white">{{ $jumlahSelesai }} dari {{ $jumlahTotal }} selesai ({{ $persen }}%)</span>
                </div>
                <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-emerald-950/50">
                    <div class="h-full rounded-full bg-emerald-300 transition-[width] duration-500" style="width: {{ $persen }}%"></div>
                </div>
            </div>
        </section>

        {{-- Daftar 5 Modul Interaktif (Liquid Glass Serasi) --}}
        <section class="space-y-3">
            @foreach($materi as $slug => $judulMateri)
                @php $selesai = in_array($slug, $dibaca, true); @endphp
                <a href="{{ route('warga.belajar.materi', $slug) }}"
                   class="kartu-aksi block p-4">
                    <div class="flex items-start gap-3.5">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl text-sm font-extrabold tabular-nums {{ $selesai ? 'bg-[#156147] text-white shadow-xs' : 'bg-[#156147]/10 text-[#156147] ring-1 ring-[#156147]/15' }}">
                            @if($selesai)
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $loop->iteration }}
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-base font-extrabold tracking-tight text-[#14201b]">{{ $judulMateri }}</h2>
                                <span class="badge shrink-0 {{ $selesai ? 'bg-[#156147]/12 text-[#156147]' : 'bg-white/80 text-[#546960] ring-1 ring-[#14201b]/10' }}">
                                    {{ $selesai ? 'Tuntas' : '2 menit' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-[#546960] leading-relaxed text-pretty">
                                {{ $ringkas[$slug] ?? '' }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </section>

        {{-- Ajakan ke Permainan --}}
        <a href="{{ route('warga.permainan') }}" class="kartu-aksi flex items-center justify-between gap-3 border-emerald-200 bg-emerald-50/60 p-4">
            <div class="min-w-0">
                <p class="text-sm font-bold text-emerald-950">Siap uji kemampuan pilah sampah?</p>
                <p class="text-xs text-emerald-800">Coba Tantangan Pilah Sampah sekarang!</p>
            </div>
            <span class="btn-utama btn-kecil shrink-0">Main</span>
        </a>
    </div>
</x-layout>
