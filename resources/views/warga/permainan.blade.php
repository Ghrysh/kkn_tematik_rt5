<x-layout judul="Tantangan Pilah Sampah — RW 04 Nyengseret" navigasi="warga">
    <div
        x-data="permainanPilah({
            soal: @js($soal),
            urlSimpan: @js(route('warga.permainan.skor')),
            csrf: @js(csrf_token()),
            skorTerbaik: {{ $skorTerbaik }},
        })"
        class="space-y-5"
    >
        {{-- Layar Awal Permainan --}}
        <section x-show="status === 'awal'" class="space-y-4 anim-muncul">
            <div class="hero-hijau rounded-3xl p-6 text-center shadow-md shadow-emerald-950/15 space-y-4">
                <div class="flex justify-center">
                    <x-maskot ukuran="lg" suasana="senang" />
                </div>
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-emerald-50 ring-1 ring-white/20">
                        Permainan Interaktif · {{ count($soal) }} Soal
                    </span>
                    <h1 class="text-2xl font-extrabold text-white">Tantangan Pilah Sampah</h1>
                    <p class="text-sm text-emerald-100 text-pretty max-w-sm mx-auto">
                        Bantu Kang Pilah memasukkan sampah rumah tangga ke tempat yang tepat: <strong>Organik</strong>, <strong>Anorganik</strong>, <strong>B3</strong>, atau <strong>Residu</strong>!
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                    <x-tombol-suara
                        id="intro-game"
                        :terang="true"
                        :audio="asset('audio/intro-game.mp3')"
                        label="Dengarkan aturan main"
                        teks="Yuk kita latihan santai lewat Tantangan Pilah Sampah!"
                    />
                </div>
            </div>

            <div class="kartu p-5 space-y-4">
                <div class="flex items-center justify-between rounded-2xl bg-emerald-50/70 px-4 py-3">
                    <div>
                        <p class="text-xs font-semibold text-emerald-800">Skor Terbaik Anda</p>
                        <p class="text-2xl font-extrabold text-emerald-900 tabular-nums"><span x-text="skorTerbaik"></span> <span class="text-sm font-semibold text-emerald-700">/ 100</span></p>
                    </div>
                    <span class="badge bg-white text-emerald-800 ring-1 ring-emerald-200">
                        {{ $jumlahMain > 0 ? "Sudah main {$jumlahMain}x" : 'Belum pernah main' }}
                    </span>
                </div>

                <button type="button" @click="mulai()" class="btn-utama w-full text-base">
                    <span>Mulai Bermain Sekarang</span>
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </button>
            </div>
        </section>

        {{-- Layar Bermain --}}
        <section x-show="status === 'main'" x-cloak class="space-y-4">
            {{-- Progress Bar Soal --}}
            <div class="kartu p-4 space-y-2">
                <div class="flex items-center justify-between text-xs font-bold text-zinc-700 tabular-nums">
                    <span>Soal <span x-text="indeks + 1"></span> dari <span x-text="daftarSoal.length"></span></span>
                    <span class="text-emerald-700">Benar: <span x-text="benar"></span></span>
                </div>
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-zinc-100">
                    <div class="h-full rounded-full bg-emerald-600 transition-[width] duration-300"
                         :style="'width: ' + Math.round(((indeks + 1) / daftarSoal.length) * 100) + '%'"></div>
                </div>
            </div>

            {{-- Kartu Sampah yang Muncul --}}
            <div class="kartu p-5 text-center space-y-4 anim-muncul" :key="indeks">
                <div class="flex items-center justify-center gap-3">
                    <x-maskot ukuran="sm" suasana="ramah" />
                    <div class="rounded-2xl bg-emerald-50 px-3.5 py-2 text-left text-xs font-semibold text-emerald-900">
                        "Sampah ini masuk ke tempat mana ya?"
                    </div>
                </div>

                <div class="mx-auto flex size-24 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-50 to-emerald-100/80 text-emerald-800 ring-1 ring-emerald-200 shadow-xs"
                     :class="umpanBalik && umpanBalik.benar ? 'anim-loncat' : ''">
                    {{-- Sisa Nasi / Buah / Daun (Organik) --}}
                    <svg x-show="soalAktif && soalAktif.ikon === 'nasi'" class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="M8 24h32c0 9-7 15-16 15S8 33 8 24Z" fill="#059669" stroke="#064e3b" stroke-width="2.5"/>
                        <path d="M12 24c1-6 6-10 12-10s11 4 12 10" fill="#ffffff" stroke="#064e3b" stroke-width="2.5"/>
                        <circle cx="20" cy="19" r="2.5" fill="#34d399"/><circle cx="27" cy="20" r="2" fill="#10b981"/>
                    </svg>
                    <svg x-show="soalAktif && ['buah','daun'].includes(soalAktif.ikon)" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="M22 39C11 39 7 30 9 21c3-10 17-12 30-13-1 14-4 31-17 31Z" fill="#34d399" stroke="#064e3b" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="M10 38c6-7 13-13 22-18" stroke="#064e3b" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    {{-- Botol Plastik / Kardus / Kaleng (Anorganik) --}}
                    <svg x-show="soalAktif && soalAktif.ikon === 'botol'" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <rect x="20" y="6" width="8" height="5" rx="1.5" fill="#0f766e"/>
                        <path d="M19 11h10l3 6v21a4 4 0 0 1-4 4h-8a4 4 0 0 1-4-4V17l3-6Z" fill="#99f6e4" stroke="#0f766e" stroke-width="2.5"/>
                        <path d="M16 24h16M16 31h16" stroke="#0f766e" stroke-width="2"/>
                    </svg>
                    <svg x-show="soalAktif && soalAktif.ikon === 'kardus'" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <rect x="9" y="15" width="30" height="24" rx="3" fill="#5eead4" stroke="#115e59" stroke-width="2.5"/>
                        <path d="M9 21h30M24 15v9" stroke="#115e59" stroke-width="2.5"/>
                    </svg>
                    <svg x-show="soalAktif && soalAktif.ikon === 'kaleng'" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <rect x="15" y="10" width="18" height="28" rx="4" fill="#a7f3d0" stroke="#065f46" stroke-width="2.5"/>
                        <path d="M15 17h18M15 31h18" stroke="#065f46" stroke-width="2"/>
                    </svg>
                    {{-- Baterai / Lampu (B3) --}}
                    <svg x-show="soalAktif && soalAktif.ikon === 'baterai'" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <rect x="20" y="7" width="8" height="4" rx="1" fill="#881337"/>
                        <rect x="14" y="11" width="20" height="29" rx="4" fill="#fda4af" stroke="#881337" stroke-width="2.5"/>
                        <path d="M25 18l-5 8h5l-2 7 6-9h-5l1-6Z" fill="#881337"/>
                    </svg>
                    <svg x-show="soalAktif && soalAktif.ikon === 'lampu'" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <path d="M16 21a8 8 0 1 1 16 0c0 4-3 6-4 10h-8c-1-4-4-6-4-10Z" fill="#fecdd3" stroke="#881337" stroke-width="2.5"/>
                        <rect x="19" y="31" width="10" height="6" rx="2" fill="#881337"/>
                    </svg>
                    {{-- Popok / Tisu (Residu) --}}
                    <svg x-show="soalAktif && ['popok','tisu'].includes(soalAktif.ikon)" x-cloak class="size-13" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <rect x="10" y="13" width="28" height="24" rx="6" fill="#e4e4e7" stroke="#3f3f46" stroke-width="2.5"/>
                        <path d="M17 21h14M17 27h10" stroke="#52525b" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-xl font-extrabold text-zinc-900" x-text="soalAktif?.nama"></h2>
                    <p class="mt-1 text-xs text-zinc-500">Pilih satu tempat sampah di bawah ini</p>
                </div>

                {{-- 4 Tombol Tempat Sampah Liquid Glass Serasi --}}
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button
                        type="button"
                        @click="pilih('organik')"
                        :disabled="umpanBalik !== null"
                        class="flex min-h-20 cursor-pointer flex-col items-center justify-center rounded-2xl border border-white/85 bg-emerald-50/75 p-3 text-[#14201b] shadow-xs backdrop-blur-md transition-all hover:bg-emerald-50 active:scale-95 disabled:opacity-60"
                    >
                        <span class="text-sm font-extrabold text-[#156147]">Organik</span>
                        <span class="text-[11px] font-medium text-[#4a6258]">Sisa makanan &amp; daun</span>
                    </button>

                    <button
                        type="button"
                        @click="pilih('anorganik')"
                        :disabled="umpanBalik !== null"
                        class="flex min-h-20 cursor-pointer flex-col items-center justify-center rounded-2xl border border-white/85 bg-teal-50/75 p-3 text-[#14201b] shadow-xs backdrop-blur-md transition-all hover:bg-teal-50 active:scale-95 disabled:opacity-60"
                    >
                        <span class="text-sm font-extrabold text-teal-800">Anorganik</span>
                        <span class="text-[11px] font-medium text-[#4a6258]">Plastik, kertas, kaleng</span>
                    </button>

                    <button
                        type="button"
                        @click="pilih('b3')"
                        :disabled="umpanBalik !== null"
                        class="flex min-h-20 cursor-pointer flex-col items-center justify-center rounded-2xl border border-white/85 bg-rose-50/70 p-3 text-[#14201b] shadow-xs backdrop-blur-md transition-all hover:bg-rose-50 active:scale-95 disabled:opacity-60"
                    >
                        <span class="text-sm font-extrabold text-rose-800">B3</span>
                        <span class="text-[11px] font-medium text-[#5e5255]">Baterai, lampu, obat</span>
                    </button>

                    <button
                        type="button"
                        @click="pilih('residu')"
                        :disabled="umpanBalik !== null"
                        class="flex min-h-20 cursor-pointer flex-col items-center justify-center rounded-2xl border border-white/85 bg-white/75 p-3 text-[#14201b] shadow-xs backdrop-blur-md transition-all hover:bg-white active:scale-95 disabled:opacity-60"
                    >
                        <span class="text-sm font-extrabold text-[#364740]">Residu</span>
                        <span class="text-[11px] font-medium text-[#5a6c64]">Popok, tisu, masker</span>
                    </button>
                </div>
            </div>

            {{-- Umpan Balik Instan + Voice-Over Penjelasan --}}
            <div x-show="umpanBalik" x-cloak class="kartu p-5 space-y-3.5 anim-muncul"
                 :class="umpanBalik?.benar ? 'border-emerald-300 bg-emerald-50/80' : 'border-zinc-300 bg-white'">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-base font-extrabold"
                           :class="umpanBalik?.benar ? 'text-emerald-800' : 'text-zinc-900'"
                           x-text="umpanBalik?.judul"></p>
                        <p class="mt-1 text-sm text-zinc-700 leading-relaxed" x-text="umpanBalik?.penjelasan"></p>
                    </div>
                    <button
                        type="button"
                        @click="$store.audio.toggleBicara(umpanBalik.penjelasan, 'feedback-' + indeks, @js(asset('audio/game-')) + indeks + '.mp3')"
                        aria-label="Dengarkan penjelasan"
                        class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-white text-emerald-700 hover:bg-emerald-100"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8.5a5 5 0 010 7"/>
                        </svg>
                    </button>
                </div>

                <button type="button" @click="soalBerikutnya()" class="btn-utama w-full">
                    <span x-text="indeks + 1 < daftarSoal.length ? 'Lanjut Soal Berikutnya' : 'Lihat Hasil Akhir'"></span>
                </button>
            </div>
        </section>

        {{-- Layar Hasil Akhir --}}
        <section x-show="status === 'selesai'" x-cloak class="space-y-4 anim-muncul">
            <div class="hero-hijau rounded-3xl p-6 text-center shadow-md space-y-4">
                <div class="flex justify-center">
                    <x-maskot ukuran="lg" suasana="senang" />
                </div>
                <div class="space-y-1">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200">Tantangan Selesai!</p>
                    <p class="text-4xl font-extrabold text-white tabular-nums"><span x-text="skorAkhir"></span><span class="text-lg font-semibold text-emerald-200">/100</span></p>
                    <p class="text-sm text-emerald-100">
                        Anda menjawab benar <strong x-text="benar"></strong> dari <strong x-text="daftarSoal.length"></strong> jenis sampah.
                    </p>
                </div>
                <p class="rounded-2xl bg-white/15 px-4 py-2.5 text-xs font-medium text-white ring-1 ring-white/20"
                   x-text="skorAkhir >= 80 ? 'Luar biasa! Anda sudah sangat mahir memilah sampah dari rumah.' : (skorAkhir >= 60 ? 'Bagus sekali! Sedikit lagi jadi juara pilah sampah RW 04.' : 'Tetap semangat! Yuk baca lagi materi singkatnya lalu coba lagi.')">
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" @click="mulai()" class="btn-kedua w-full">Main Lagi</button>
                <a href="{{ route('warga.beranda') }}" class="btn-utama w-full">Ke Beranda</a>
            </div>
        </section>
    </div>
</x-layout>
