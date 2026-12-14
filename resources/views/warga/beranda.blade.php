<x-layout judul="Edukasi Pilah Sampah — RW 04 Nyengseret" navigasi="warga">
    @php
        $adaVideoVeo = file_exists(public_path('video/edukasi-pilah.mp4'));
        $adeganVideo = [
            [
                'slug' => 'jenis-sampah',
                'judul' => '1. Kenapa Harus Dipilah?',
                'ringkas' => 'Lebih dari 50% sampah di rumah kita adalah sisa dapur yang bisa diolah agar RW 04 tetap bersih dan sehat.',
                'audio' => asset('audio/adegan-1.mp3'),
                'urlSelesai' => route('warga.belajar.materi', 'jenis-sampah'),
                'fase' => [
                    ['mulai' => 0, 'teks' => 'Lebih dari 50% sampah rumah tangga adalah sisa dapur yang sebenarnya bisa diolah.'],
                    ['mulai' => 35, 'teks' => 'Jika semua sampah dicampur, rumah cepat bau, mengundang lalat, dan menumpuk di TPA.'],
                    ['mulai' => 70, 'teks' => 'Dengan memilah dari rumah, lingkungan RW 04 jadi jauh lebih bersih dan sehat!'],
                ],
            ],
            [
                'slug' => 'cara-memilah',
                'judul' => '2. Kenali 4 Jenis Sampah',
                'ringkas' => 'Kenali 4 jenis sampah rumah tangga: Organik, Anorganik, B3 Berbahaya, dan Residu.',
                'audio' => asset('audio/adegan-2.mp3'),
                'urlSelesai' => route('warga.belajar.materi', 'cara-memilah'),
                'fase' => [
                    ['mulai' => 0, 'teks' => 'Pertama, ORGANIK: sisa nasi, potongan sayur, dan kulit buah yang mudah membusuk.'],
                    ['mulai' => 31, 'teks' => 'Kedua, ANORGANIK: botol plastik, kardus, dan kaleng bersih yang bisa didaur ulang.'],
                    ['mulai' => 58, 'teks' => 'Ketiga, B3 BERBAHAYA: baterai bekas, lampu rusak, dan bahan kimia beracun.'],
                    ['mulai' => 81, 'teks' => 'Keempat, RESIDU: popok sekali pakai dan tisu kotor yang tidak bisa didaur ulang.'],
                ],
            ],
            [
                'slug' => 'olah-organik',
                'judul' => '3. Cara Praktis di Dapur',
                'ringkas' => 'Tidak perlu tempat sampah mahal — cukup ember bekas, kardus, tiriskan kuah, dan bilas botol.',
                'audio' => asset('audio/adegan-3.mp3'),
                'urlSelesai' => route('warga.belajar.materi', 'olah-organik'),
                'fase' => [
                    ['mulai' => 0, 'teks' => 'Tidak perlu beli tempat sampah mahal! Pakai ember bekas bertutup, kardus, dan kantong.'],
                    ['mulai' => 39, 'teks' => 'Tiriskan kuah makanan sebelum masuk wadah organik agar tidak cepat bau.'],
                    ['mulai' => 69, 'teks' => 'Bilas sebentar botol bekas agar bersih dan tidak mengundang semut di dapur.'],
                ],
            ],
            [
                'slug' => 'bank-sampah',
                'judul' => '4. Sampah Dapur Jadi Berkah',
                'ringkas' => 'Sisa sayur dan kulit buah bisa jadi kompos ember tumpuk, biopori, atau eco-enzyme.',
                'audio' => asset('audio/adegan-4.mp3'),
                'urlSelesai' => route('warga.belajar.materi', 'bank-sampah'),
                'fase' => [
                    ['mulai' => 0, 'teks' => 'Sampah dapur bisa jadi berkah! Olah sisa sayur & kulit buah di komposter ember tumpuk.'],
                    ['mulai' => 39, 'teks' => 'Bisa juga dibuat lubang biopori atau eco-enzyme untuk menyuburkan tanaman di rumah.'],
                    ['mulai' => 71, 'teks' => 'Belum sempat mengolah sendiri? Cukup pisahkan agar siap disalurkan ke pengolah organik RW 04.'],
                ],
            ],
            [
                'slug' => 'b3-residu',
                'judul' => '5. Tabung ke Bank Sampah',
                'ringkas' => 'Botol plastik, kardus, dan kaleng bersih bisa ditabung ke Bank Sampah RW 04.',
                'audio' => asset('audio/adegan-5.mp3'),
                'urlSelesai' => route('warga.belajar.materi', 'b3-residu'),
                'fase' => [
                    ['mulai' => 0, 'teks' => 'Botol plastik, kardus, kertas, dan kaleng yang bersih serta kering punya nilai ekonomi.'],
                    ['mulai' => 37, 'teks' => 'Kumpulkan terpisah lalu timbang dan setor ke Bank Sampah RW 04!'],
                    ['mulai' => 69, 'teks' => 'Lingkungan RW 04 makin rapi, keluarga pun dapat tabungan tambahan. Yuk mulai hari ini!'],
                ],
            ],
        ];
        $skorGame = (int) ($keluarga->skor_game ?? 0);
        $selesaiCount = count($dibaca);
    @endphp

    <div class="space-y-5">
        {{-- Sapaan Ringkas --}}
        <div class="flex items-end justify-between gap-3 px-1">
            <div class="min-w-0">
                <p class="text-xs font-medium text-[#546960]">Selamat datang,</p>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#14201b] truncate">{{ $keluarga->nama_kk }}</h1>
            </div>
            <div class="flex items-center gap-1.5 rounded-full border border-white/80 bg-white/70 px-3 py-1.5 shadow-2xs backdrop-blur-md shrink-0">
                <span class="size-2 rounded-full bg-[#156147]"></span>
                <span class="text-xs font-bold text-[#14201b] tabular-nums">{{ $selesaiCount }}/{{ $jumlahMateri }} Selesai</span>
            </div>
        </div>

        {{-- PEMUTAR ANIMASI STOP-MOTION BERGAYA LIQUID GLASS (Terang, Bening, Profesional) --}}
        @if($adaVideoVeo)
            <section class="kartu overflow-hidden p-3">
                <video controls playsinline class="aspect-video w-full rounded-2xl bg-[#e7f0eb]">
                    <source src="{{ asset('video/edukasi-pilah.mp4') }}" type="video/mp4">
                </video>
                <div class="px-2 pt-3 pb-1">
                    <h2 class="text-base font-extrabold text-[#14201b]">Video Panduan Pilah Sampah RW 04</h2>
                    <p class="mt-0.5 text-xs text-[#546960]">Tekan tombol putar di atas untuk menyimak panduan lengkap.</p>
                </div>
            </section>
        @else
            <section
                x-ref="wadahPemutar"
                x-data="pemutarEdukasi({
                    adegan: @js($adeganVideo),
                    csrf: @js(csrf_token()),
                    selesaiSlugs: @js($dibaca),
                })"
                @keydown.escape.window="tutupLayarPenuh()"
                :class="layarPenuh
                    ? 'fixed inset-0 z-50 flex h-dvh w-screen flex-col bg-[#edf4f0]/95 backdrop-blur-2xl text-[#14201b]'
                    : 'kartu overflow-hidden p-3 space-y-3.5 anim-muncul'"
            >
                {{-- Header khusus saat mode Layar Penuh Potrait (Liquid Glass Terang) --}}
                <div x-show="layarPenuh" x-cloak class="flex items-center justify-between gap-3 px-4 pt-[max(1rem,env(safe-area-inset-top))] pb-2">
                    <div class="min-w-0">
                        <span class="text-[11px] font-semibold text-[#546960] tabular-nums">
                            Bagian <span x-text="indeks + 1"></span> dari <span x-text="adegan.length"></span>
                        </span>
                        <h2 class="text-base font-extrabold text-[#14201b] truncate" x-text="aktif?.judul"></h2>
                    </div>

                    <button
                        type="button"
                        @click="toggleLayarPenuh()"
                        aria-label="Kecilkan layar"
                        class="btn-kedua btn-kecil px-3.5 text-xs font-bold"
                    >
                        <span>Kecilkan</span>
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Panggung Animasi Stop-Motion --}}
                <div
                    class="relative w-full overflow-hidden"
                    :class="layarPenuh ? 'flex-1 mx-auto max-w-md w-full px-4 flex flex-col justify-center' : ''"
                >
                    <div
                        class="relative w-full overflow-hidden rounded-[1.25rem] border border-white/85 shadow-inner"
                        :class="layarPenuh ? 'h-full max-h-[54dvh] rounded-[1.75rem] shadow-lg' : 'aspect-[4/3] sm:aspect-video'"
                    >
                        <x-panggung-animasi />

                        {{-- Tombol Putar Besar di Tengah saat Belum Diputar (z-10) --}}
                        <button
                            type="button"
                            @click="togglePutar()"
                            :aria-label="sedangPutar ? 'Jeda animasi' : 'Putar animasi'"
                            class="absolute inset-0 z-10 flex cursor-pointer items-center justify-center group"
                        >
                            <span
                                x-show="!sedangPutar"
                                class="flex size-16 items-center justify-center rounded-full border border-white/90 bg-white/80 text-[#156147] shadow-lg backdrop-blur-xl transition-transform duration-150 group-hover:scale-105 group-active:scale-95"
                            >
                                <svg class="size-7 ml-1" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M8 5.14v14l11-7-11-7z"/>
                                </svg>
                            </span>
                        </button>

                        {{-- Badge Kiri Atas (Liquid Glass Pill) --}}
                        <div x-show="!layarPenuh" class="pointer-events-none absolute top-3 left-3 z-20 flex items-center gap-2">
                            <span class="rounded-full border border-white/85 bg-white/75 px-3 py-1 text-[11px] font-bold text-[#14201b] shadow-2xs backdrop-blur-md tabular-nums">
                                <span x-text="indeks + 1"></span> / <span x-text="adegan.length"></span>
                            </span>
                            <span x-show="sedangPutar" x-cloak class="inline-flex items-center gap-1 rounded-full bg-[#156147] px-2.5 py-1 text-[11px] font-bold text-white shadow-2xs">
                                <span class="flex h-2.5 items-end gap-0.5" aria-hidden="true">
                                    <span class="bar-suara-1 h-full w-0.5 rounded-full bg-white"></span>
                                    <span class="bar-suara-2 h-full w-0.5 rounded-full bg-white"></span>
                                    <span class="bar-suara-3 h-full w-0.5 rounded-full bg-white"></span>
                                </span>
                                <span>Suara</span>
                            </span>
                        </div>

                        {{-- Tombol Perbesar Layar Penuh Potrait (Liquid Glass Pill, z-30) --}}
                        <button
                            x-show="!layarPenuh"
                            type="button"
                            @click.stop="toggleLayarPenuh()"
                            aria-label="Perbesar ke layar penuh potrait"
                            class="absolute top-3 right-3 z-30 inline-flex min-h-9 cursor-pointer items-center gap-1.5 rounded-full border border-white/85 bg-white/78 px-3.5 text-xs font-bold text-[#14201b] shadow-xs backdrop-blur-md transition hover:bg-white active:scale-95"
                        >
                            <svg class="size-3.5 text-[#156147]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                            </svg>
                            <span>Perbesar</span>
                        </button>
                    </div>
                </div>

                {{-- Panel Bawah Liquid Glass: Progress, Subtitle, & Kontrol --}}
                <div
                    :class="layarPenuh
                        ? 'mx-auto w-full max-w-md px-4 pt-3 pb-[max(1.25rem,env(safe-area-inset-bottom))] space-y-3.5'
                        : 'px-1.5 pb-1 space-y-3.5'"
                >
                    {{-- Progress Bar 5 Bagian --}}
                    <div class="grid grid-cols-5 gap-1.5">
                        <template x-for="(item, idx) in adegan" :key="idx">
                            <div class="h-1.5 overflow-hidden rounded-full bg-[#156147]/12">
                                <div
                                    class="h-full rounded-full bg-[#156147] transition-[width] duration-200"
                                    :style="'width: ' + (idx < indeks ? 100 : (idx === indeks ? (sedangPutar ? Math.max(8, progres) : (tamat ? 100 : 0)) : 0)) + '%'"
                                ></div>
                            </div>
                        </template>
                    </div>

                    {{-- Judul & Subtitle Kontras Jelas --}}
                    <div class="space-y-1">
                        <h2 x-show="!layarPenuh" class="text-base font-extrabold tracking-tight text-[#14201b]" x-text="aktif?.judul"></h2>
                        <p
                            class="leading-relaxed font-medium text-[#3b4f47] text-pretty"
                            :class="layarPenuh ? 'rounded-2xl border border-white/85 bg-white/75 px-4 py-3 text-base text-[#14201b] shadow-2xs backdrop-blur-md min-h-20' : 'text-sm min-h-11'"
                            x-text="subtitleAktif"
                        ></p>
                    </div>

                    {{-- Tombol Kontrol Utama --}}
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="sebelumnya()"
                            :disabled="indeks === 0"
                            aria-label="Bagian sebelumnya"
                            class="btn-kedua btn-kecil px-3.5"
                        >
                            ‹ Kembali
                        </button>

                        <button
                            type="button"
                            @click="togglePutar()"
                            class="btn-utama btn-kecil flex-1"
                        >
                            <span x-show="!sedangPutar" class="inline-flex items-center gap-1.5">
                                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                                <span x-text="tamat ? 'Putar Ulang' : 'Putar Animasi'"></span>
                            </span>
                            <span x-show="sedangPutar" x-cloak class="inline-flex items-center gap-1.5">
                                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
                                <span>Jeda</span>
                            </span>
                        </button>

                        <button
                            type="button"
                            @click="berikutnya()"
                            :disabled="indeks === adegan.length - 1"
                            aria-label="Bagian berikutnya"
                            class="btn-kedua btn-kecil px-3.5"
                        >
                            Lanjut ›
                        </button>
                    </div>

                    {{-- Pilihan Cepat 5 Bagian --}}
                    <div class="flex items-center gap-1.5 overflow-x-auto pt-0.5">
                        <template x-for="(item, idx) in adegan" :key="idx">
                            <button
                                type="button"
                                @click="pilihAdegan(idx)"
                                class="shrink-0 cursor-pointer rounded-xl px-3 py-1.5 text-xs font-bold transition-colors"
                                :class="indeks === idx
                                    ? 'bg-[#156147] text-white shadow-2xs'
                                    : (selesaiSlugs.includes(item.slug) ? 'border border-[#156147]/20 bg-[#156147]/10 text-[#156147]' : 'border border-white/80 bg-white/60 text-[#4c6158] hover:bg-white')"
                                x-text="(idx + 1) + '. ' + item.judul.replace(/^\d+\.\s*/, '').split(' ').slice(0, 2).join(' ')"
                            ></button>
                        </template>
                    </div>
                </div>
            </section>
        @endif

        {{-- Kartu Ajakan Kuesioner (Liquid Glass Serasi) --}}
        @if(! $keluarga->pretest)
            <a href="{{ route('warga.kuesioner', 'pre') }}" class="kartu-aksi block p-4">
                <div class="flex items-center gap-3.5">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#156147]/12 text-[#156147] ring-1 ring-[#156147]/15">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-[#14201b]">Isi Kuesioner Awal (Pre-test)</p>
                        <p class="text-xs text-[#546960]">Mohon bantu isi kuesioner singkat KKN RW 04.</p>
                    </div>
                    <span class="btn-utama btn-kecil shrink-0">Isi</span>
                </div>
            </a>
        @elseif($posttestDibuka && ! $keluarga->posttest)
            <a href="{{ route('warga.kuesioner', 'post') }}" class="kartu-aksi block p-4">
                <div class="flex items-center gap-3.5">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#156147]/12 text-[#156147] ring-1 ring-[#156147]/15">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11l3 3L22 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-[#14201b]">Isi Kuesioner Akhir (Post-test)</p>
                        <p class="text-xs text-[#546960]">Ceritakan perubahan setelah menyimak edukasi.</p>
                    </div>
                    <span class="btn-utama btn-kecil shrink-0">Isi</span>
                </div>
            </a>
        @endif

        {{-- 2 Kartu Liquid Glass: Main Pilah & Baca Detail --}}
        <section class="grid grid-cols-2 gap-3">
            <a href="{{ route('warga.permainan') }}" class="kartu-aksi p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-[#156147]/10 text-[#156147] ring-1 ring-[#156147]/15">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4"/><path d="M8 10v4"/><circle cx="15" cy="13" r="1"/><circle cx="18" cy="11" r="1"/>
                        </svg>
                    </span>
                    <span class="badge bg-white/80 text-[#156147] ring-1 ring-[#156147]/15 tabular-nums">{{ $skorGame > 0 ? $skorGame : '10 Soal' }}</span>
                </div>
                <div>
                    <p class="text-base font-extrabold tracking-tight text-[#14201b]">Main Pilah</p>
                    <p class="mt-0.5 text-xs text-[#546960]">{{ $skorGame > 0 ? 'Skor terbaik Anda' : 'Latihan seru di HP' }}</p>
                </div>
            </a>

            <a href="{{ route('warga.belajar') }}" class="kartu-aksi p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-[#156147]/10 text-[#156147] ring-1 ring-[#156147]/15">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>
                        </svg>
                    </span>
                    <span class="badge bg-white/80 text-[#156147] ring-1 ring-[#156147]/15 tabular-nums">{{ $selesaiCount }}/{{ $jumlahMateri }}</span>
                </div>
                <div>
                    <p class="text-base font-extrabold tracking-tight text-[#14201b]">Baca Detail</p>
                    <p class="mt-0.5 text-xs text-[#546960]">5 modul ringkas</p>
                </div>
            </a>
        </section>
    </div>
</x-layout>
