@php
    $narasi = [
        'Kenapa sampah harus dipilah dari rumah? Di Bandung, lebih dari separuh sampah rumah tangga adalah sampah organik dapur yang sebenarnya bisa diolah. Jika semua dicampur, sampah jadi bau, mengundang lalat, dan menumpuk di TPA.',
        'Ada empat jenis sampah rumah tangga. Sentuh tiap kartu untuk melihat contohnya. Pertama Organik seperti sisa nasi dan kulit buah. Kedua Anorganik seperti botol plastik, kardus, dan kaleng. Ketiga B3 seperti baterai dan lampu rusak. Keempat Residu seperti popok dan tisu kotor.',
        'Tips mudah mengingatnya: cepat membusuk berarti Organik. Bersih dan bisa didaur ulang berarti Anorganik. Beracun atau tajam berarti B3. Sisanya yang tidak bisa didaur ulang masuk Residu. Mudah kan?',
    ];
    $audioSlide = [
        asset('audio/materi-jenis-sampah-0.mp3'),
        asset('audio/materi-jenis-sampah-1.mp3'),
        asset('audio/materi-jenis-sampah-2.mp3'),
    ];
@endphp

<x-layout :judul="$judul . ' — Sampah Tuntas RW 04'" navigasi="warga">
    <div x-data="ceritaMateri(@js($narasi), @js($audioSlide))" class="space-y-5">
        @include('warga.materi._header_slide')

        {{-- Slide 0: Mengapa harus dipilah --}}
        <article x-show="slide === 0" class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Fakta Penting</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Kenapa harus dipilah dari rumah?</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Lebih dari <strong>50% sampah rumah tangga</strong> adalah sisa makanan dan dapur. Kalau dicampur dengan plastik dan kertas, semuanya jadi kotor, bau, dan tidak bisa dimanfaatkan lagi.
            </p>
            <div class="grid grid-cols-2 gap-3 pt-1">
                <div class="rounded-2xl border border-zinc-200 bg-zinc-50 p-3.5">
                    <p class="text-xs font-bold text-zinc-700">Jika Dicampur</p>
                    <p class="mt-1 text-xs text-zinc-600 leading-relaxed">Cepat bau, berair, mengundang lalat, dan membebani TPA.</p>
                </div>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                    <p class="text-xs font-bold text-emerald-900">Jika Dipilah</p>
                    <p class="mt-1 text-xs text-emerald-800 leading-relaxed">Rumah bersih, organik jadi kompos, anorganik bernilai jual!</p>
                </div>
            </div>
        </article>

        {{-- Slide 1: 4 Kartu Interaktif (Sentuh untuk buka contoh) --}}
        <article x-show="slide === 1" x-cloak class="kartu p-5 space-y-3.5 anim-muncul">
            <div>
                <span class="badge bg-emerald-100 text-emerald-800">Sentuh Kartu</span>
                <h2 class="mt-1.5 text-lg font-extrabold text-zinc-900">4 Jenis Sampah Rumah Tangga</h2>
                <p class="text-xs text-zinc-600">Ketuk setiap kartu di bawah untuk melihat contohnya.</p>
            </div>

            <div class="space-y-2.5">
                @foreach([
                    ['kunci' => 'org', 'judul' => '1. Organik (Mudah Membusuk)', 'warna' => 'border-emerald-200 bg-emerald-50/70 text-emerald-900', 'isi' => 'Sisa nasi, sayur, kulit buah, ampas teh/kopi, tulang ikan, daun kering. Bisa diolah jadi kompos atau pakan maggot.'],
                    ['kunci' => 'anorg', 'judul' => '2. Anorganik (Daur Ulang)', 'warna' => 'border-teal-200 bg-teal-50/70 text-teal-900', 'isi' => 'Botol plastik, gelas minuman, kardus, kertas, kaleng susu, botol kaca. Pastikan bersih & kering lalu tabung ke Bank Sampah.'],
                    ['kunci' => 'b3', 'judul' => '3. B3 (Bahan Berbahaya)', 'warna' => 'border-rose-200 bg-rose-50/70 text-rose-900', 'isi' => 'Baterai bekas, lampu neon, obat kedaluwarsa, kaleng semprot nyamuk, pecahan kaca tajam. Simpan terpisah di wadah aman.'],
                    ['kunci' => 'res', 'judul' => '4. Residu (Sisa Akhir)', 'warna' => 'border-zinc-300 bg-zinc-100/70 text-zinc-900', 'isi' => 'Popok bayi sekali pakai, pembalut, tisu kotor, masker bekas, bungkus sachet berlapis foil, puntung rokok.'],
                ] as $item)
                    <button type="button" @click="toggleKartu(@js($item['kunci']))"
                            class="w-full rounded-2xl border p-3.5 text-left transition-all {{ $item['warna'] }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-extrabold">{{ $item['judul'] }}</span>
                            <span class="text-xs font-bold" x-text="terbuka[@js($item['kunci'])] ? 'Tutup ▲' : 'Lihat ▼'"></span>
                        </div>
                        <p x-show="terbuka[@js($item['kunci'])]" x-cloak class="mt-2 text-xs leading-relaxed opacity-90">
                            {{ $item['isi'] }}
                        </p>
                    </button>
                @endforeach
            </div>
        </article>

        {{-- Slide 2: Ringkasan Kilat --}}
        <article x-show="slide === 2" x-cloak class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Ingat Cepat</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Cara Cepat Membedakan</h2>
            <ul class="space-y-2.5 text-sm text-zinc-700">
                <li class="flex items-start gap-2.5 rounded-xl bg-emerald-50/60 p-3">
                    <span class="font-extrabold text-emerald-700">✓</span>
                    <span>Cepat busuk &amp; berasal dari alam → <strong>Organik</strong></span>
                </li>
                <li class="flex items-start gap-2.5 rounded-xl bg-teal-50/60 p-3">
                    <span class="font-extrabold text-teal-700">✓</span>
                    <span>Kering, bersih, bisa didaur ulang → <strong>Anorganik</strong></span>
                </li>
                <li class="flex items-start gap-2.5 rounded-xl bg-rose-50/60 p-3">
                    <span class="font-extrabold text-rose-700">✓</span>
                    <span>Beracun, kimia, atau melukai → <strong>B3</strong></span>
                </li>
                <li class="flex items-start gap-2.5 rounded-xl bg-zinc-100/80 p-3">
                    <span class="font-extrabold text-zinc-700">✓</span>
                    <span>Tidak bisa didaur ulang → <strong>Residu</strong></span>
                </li>
            </ul>
        </article>

        @include('warga.materi._footer_slide')
    </div>
</x-layout>
