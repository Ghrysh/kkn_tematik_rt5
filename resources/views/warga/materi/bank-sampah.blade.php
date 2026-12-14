@php
    $narasi = [
        'Tahukah Bapak dan Ibu, botol plastik, kardus, kertas, dan kaleng bekas di rumah sebenarnya adalah tabungan? Jika dikumpulkan dalam kondisi bersih dan kering, sampah anorganik bisa disetor ke Bank Sampah.',
        'Agar nilainya tinggi saat ditimbang di Bank Sampah, ikuti 3 langkah: kosongkan isinya, bilas singkat jika bekas minuman atau minyak, lalu pipihkan agar tidak makan tempat.',
        'Selain lingkungan RW 4 jadi makin bersih dan rapi, tabungan Bank Sampah bisa dicairkan untuk kebutuhan rumah tangga, iuran RT, atau sembako. Yuk mulai kumpulkan dari sekarang!',
    ];
    $audioSlide = [
        asset('audio/materi-bank-sampah-0.mp3'),
        asset('audio/materi-bank-sampah-1.mp3'),
        asset('audio/materi-bank-sampah-2.mp3'),
    ];
@endphp

<x-layout :judul="$judul . ' — Sampah Tuntas RW 04'" navigasi="warga">
    <div x-data="ceritaMateri(@js($narasi), @js($audioSlide))" class="space-y-5">
        @include('warga.materi._header_slide')

        <article x-show="slide === 0" class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-teal-100 text-teal-800">Bernilai Ekonomis</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Sampah Anorganik = Tabungan!</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Jangan langsung buang kemasan yang masih bersih. Banyak barang rumah tangga yang diterima di <strong>Bank Sampah</strong>:
            </p>
            <div class="grid grid-cols-2 gap-2.5 text-xs font-bold text-teal-900">
                <div class="rounded-xl border border-teal-200 bg-teal-50/70 p-3">Botol &amp; gelas plastik</div>
                <div class="rounded-xl border border-teal-200 bg-teal-50/70 p-3">Kardus &amp; kertas HVS</div>
                <div class="rounded-xl border border-teal-200 bg-teal-50/70 p-3">Kaleng minuman &amp; susu</div>
                <div class="rounded-xl border border-teal-200 bg-teal-50/70 p-3">Botol kaca &amp; besi bekas</div>
            </div>
        </article>

        <article x-show="slide === 1" x-cloak class="kartu p-5 space-y-3.5 anim-muncul">
            <span class="badge bg-teal-100 text-teal-800">Agar Harga Maksimal</span>
            <h2 class="text-lg font-extrabold text-zinc-900">3 Langkah Siapkan Setoran</h2>
            <div class="space-y-2.5 text-sm text-zinc-700">
                <div class="flex items-start gap-3 rounded-xl bg-teal-50/50 border border-teal-100 p-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-teal-700 text-xs font-bold text-white">1</span>
                    <div>
                        <p class="font-bold text-zinc-900">Kosongkan &amp; Bilas</p>
                        <p class="text-xs text-zinc-600">Buang sisa air atau minuman di dalam botol/kaleng lalu bilas sebentar.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-xl bg-teal-50/50 border border-teal-100 p-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-teal-700 text-xs font-bold text-white">2</span>
                    <div>
                        <p class="font-bold text-zinc-900">Keringkan &amp; Lipat</p>
                        <p class="text-xs text-zinc-600">Lipat kardus dan pipihkan botol plastik agar ruang penyimpanan tetap rapi.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-xl bg-teal-50/50 border border-teal-100 p-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-teal-700 text-xs font-bold text-white">3</span>
                    <div>
                        <p class="font-bold text-zinc-900">Kumpulkan Terpisah</p>
                        <p class="text-xs text-zinc-600">Pisahkan plastik bening, kardus, dan kaleng agar proses timbang lebih cepat.</p>
                    </div>
                </div>
            </div>
        </article>

        <article x-show="slide === 2" x-cloak class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Manfaat Ganda</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Lingkungan Bersih, Dompet Terisi</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Dengan menyetor ke Bank Sampah atau pengepul daur ulang, plastik tidak berakhir di selokan atau sungai, dan keluarga mendapat manfaat tabungan tambahan!
            </p>
            <div class="rounded-2xl bg-emerald-50/80 border border-emerald-200 p-4 text-xs text-emerald-900">
                <strong>Catatan:</strong> Bawa tas belanja kain saat ke warung atau pasar agar sampah kantong kresek di rumah ikut berkurang!
            </div>
        </article>

        @include('warga.materi._footer_slide')
    </div>
</x-layout>
