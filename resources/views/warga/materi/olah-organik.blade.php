@php
    $narasi = [
        'Sampah dapur ternyata bukan sekadar sampah! Kalau diolah dengan benar, kulit buah, potongan sayur, dan sisa makanan bisa berubah jadi pupuk tanaman subur atau cairan pembersih alami.',
        'Ada tiga cara mudah mengolah sampah organik di rumah yang cocok untuk gang padat di Bandung. Sentuh tiap cara untuk melihat langkah singkatnya: Komposter Ember, Lubang Biopori, atau Eco-Enzyme.',
        'Kalau tidak sempat mengolah sendiri di rumah, cukup pisahkan sampah organik di wadah tertutup agar bisa disalurkan ke petugas pengolah organik atau budidaya maggot di RW 4!',
    ];
    $audioSlide = [
        asset('audio/materi-olah-organik-0.mp3'),
        asset('audio/materi-olah-organik-1.mp3'),
        asset('audio/materi-olah-organik-2.mp3'),
    ];
@endphp

<x-layout :judul="$judul . ' — Sampah Tuntas RW 04'" navigasi="warga">
    <div x-data="ceritaMateri(@js($narasi), @js($audioSlide))" class="space-y-5">
        @include('warga.materi._header_slide')

        <article x-show="slide === 0" class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Sampah Dapur = Berkah</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Jangan buang nutrisi dari dapur!</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Sisa sayur, kulit buah, dan ampas kopi mengandung unsur hara alami. Jika diolah, volume sampah rumah tangga bisa <strong>berkurang hingga setengahnya</strong>!
            </p>
            <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 p-4 text-xs text-emerald-900 leading-relaxed">
                Selain mengurangi bau di depan rumah, hasil olahannya bisa dipakai menyuburkan pot tanaman cabai, bunga, atau tanaman hias di teras.
            </div>
        </article>

        <article x-show="slide === 1" x-cloak class="kartu p-5 space-y-3.5 anim-muncul">
            <div>
                <span class="badge bg-emerald-100 text-emerald-800">Sentuh Pilihan</span>
                <h2 class="mt-1.5 text-lg font-extrabold text-zinc-900">3 Cara Mudah di Lahan Sempit</h2>
                <p class="text-xs text-zinc-600">Ketuk salah satu metode untuk membaca caranya.</p>
            </div>

            <div class="space-y-2.5">
                @foreach([
                    ['kunci' => 'ember', 'judul' => '1. Komposter Ember Tumpuk', 'isi' => 'Pakai 2 ember bekas cat bertutup. Lubangi dasar ember atas agar air lindi menetes ke ember bawah. Masukkan sisa dapur + sedikit tanah/daun kering. Dalam 3–4 minggu jadi kompos subur!'],
                    ['kunci' => 'biopori', 'judul' => '2. Lubang Resapan Biopori', 'isi' => 'Cocok jika ada sedikit tanah di halaman atau pinggir gang. Buat lubang diameter 10 cm, masukkan pipa berlubang, isi sampah dapur dan daun. Selain mengompos, ini juga mencegah genangan air!'],
                    ['kunci' => 'eco', 'judul' => '3. Eco-Enzyme dari Kulit Buah', 'isi' => 'Campur 1 bagian gula merah : 3 bagian kulit buah segar (jeruk, nanas, pepaya) : 10 bagian air dalam botol tertutup. Fermentasi 3 bulan jadi cairan pembersih lantai alami & pupuk cair!'],
                ] as $m)
                    <button type="button" @click="toggleKartu(@js($m['kunci']))"
                            class="w-full rounded-2xl border border-emerald-200 bg-emerald-50/60 p-3.5 text-left text-emerald-950 transition-all hover:bg-emerald-100/60">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-extrabold">{{ $m['judul'] }}</span>
                            <span class="text-xs font-bold text-emerald-700" x-text="terbuka[@js($m['kunci'])] ? 'Tutup ▲' : 'Cara ▼'"></span>
                        </div>
                        <p x-show="terbuka[@js($m['kunci'])]" x-cloak class="mt-2 text-xs leading-relaxed text-emerald-900">
                            {{ $m['isi'] }}
                        </p>
                    </button>
                @endforeach
            </div>
        </article>

        <article x-show="slide === 2" x-cloak class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Solusi Praktis</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Belum sempat mengolah sendiri?</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Tidak masalah! Yang terpenting adalah <strong>memisahkan sampah organik dari plastik dan residu</strong>.
            </p>
            <div class="rounded-2xl bg-emerald-800 p-4 text-xs text-emerald-50 leading-relaxed">
                Dengan dipilah sejak di dapur, sampah organik dari warga RW 04 jauh lebih mudah disalurkan ke komposter komunal atau pakan maggot tanpa harus dibongkar ulang.
            </div>
        </article>

        @include('warga.materi._footer_slide')
    </div>
</x-layout>
