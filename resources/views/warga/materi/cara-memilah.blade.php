@php
    $narasi = [
        'Memilah sampah di rumah tidak perlu beli tempat sampah mahal! Bapak dan Ibu cukup manfaatkan ember bekas, kardus, atau kantong yang sudah ada di rumah, lalu beri label sederhana agar seluruh keluarga tahu.',
        'Mulai dari dua atau tiga wadah dulu di dapur. Satu ember tertutup untuk sampah organik sisa dapur, satu karung atau kardus untuk anorganik bersih seperti botol dan kardus, dan satu kantong kecil untuk residu.',
        'Ingat rumus 3 langkah praktis: Pertama, tiriskan air dari sisa makanan sebelum dibuang ke wadah organik. Kedua, bilas dan keringkan botol atau gelas plastik. Ketiga, ajak anak dan seluruh keluarga ikut membiasakan!',
    ];
    $audioSlide = [
        asset('audio/materi-cara-memilah-0.mp3'),
        asset('audio/materi-cara-memilah-1.mp3'),
        asset('audio/materi-cara-memilah-2.mp3'),
    ];
@endphp

<x-layout :judul="$judul . ' — Sampah Tuntas RW 04'" navigasi="warga">
    <div x-data="ceritaMateri(@js($narasi), @js($audioSlide))" class="space-y-5">
        @include('warga.materi._header_slide')

        <article x-show="slide === 0" class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Tanpa Biaya Mahal</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Pakai wadah yang ada di rumah!</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Tidak perlu membeli tempat sampah baru. Gunakan <strong>ember cat bekas</strong>, <strong>kardus paket</strong>, atau <strong>kantong kain/karung</strong> yang sudah ada.
            </p>
            <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200 p-4 text-xs text-emerald-900 leading-relaxed">
                <strong>Tips Kang Pilah:</strong> Tempelkan tulisan besar "ORGANIK", "ANORGANIK", dan "RESIDU" di wadah agar anak-anak dan semua anggota keluarga langsung paham!
            </div>
        </article>

        <article x-show="slide === 1" x-cloak class="kartu p-5 space-y-3.5 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Susunan di Dapur</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Cukup 3 wadah praktis</h2>
            <div class="space-y-2.5">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-3.5">
                    <p class="text-sm font-extrabold text-emerald-900">Wadah 1 · Organik (Bertutup)</p>
                    <p class="mt-1 text-xs text-emerald-800">Taruh dekat tempat cuci piring untuk kulit sayur, sisa nasi, dan ampas dapur.</p>
                </div>
                <div class="rounded-2xl border border-teal-200 bg-teal-50/60 p-3.5">
                    <p class="text-sm font-extrabold text-teal-900">Wadah 2 · Anorganik (Kering)</p>
                    <p class="mt-1 text-xs text-teal-800">Kardus atau karung di sudut dapur untuk botol plastik, kaleng, dan kertas bersih.</p>
                </div>
                <div class="rounded-2xl border border-zinc-300 bg-zinc-100/70 p-3.5">
                    <p class="text-sm font-extrabold text-zinc-900">Wadah 3 · Residu (Kecil)</p>
                    <p class="mt-1 text-xs text-zinc-700">Untuk popok, tisu kotor, dan sampah yang tidak bisa diolah lagi.</p>
                </div>
            </div>
        </article>

        <article x-show="slide === 2" x-cloak class="kartu p-5 space-y-3.5 anim-muncul">
            <span class="badge bg-emerald-100 text-emerald-800">Kebiasaan Harian</span>
            <h2 class="text-lg font-extrabold text-zinc-900">3 Kebiasaan Kunci Anti Bau</h2>
            <div class="space-y-2.5 text-sm text-zinc-700">
                <div class="flex items-start gap-3 rounded-xl border border-emerald-100 bg-emerald-50/40 p-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">1</span>
                    <div>
                        <p class="font-bold text-zinc-900">Tiriskan air kuah</p>
                        <p class="text-xs text-zinc-600">Sisa makanan yang terlalu basah lebih cepat menimbulkan bau tidak sedap.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-xl border border-emerald-100 bg-emerald-50/40 p-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">2</span>
                    <div>
                        <p class="font-bold text-zinc-900">Bilas &amp; pipihkan botol</p>
                        <p class="text-xs text-zinc-600">Botol yang dibilas tidak mengundang semut, dan kalau dipipihkan jadi hemat tempat.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-xl border border-emerald-100 bg-emerald-50/40 p-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">3</span>
                    <div>
                        <p class="font-bold text-zinc-900">Ajak seluruh keluarga</p>
                        <p class="text-xs text-zinc-600">Jadikan memilah sampah kebiasaan bersama dari orang tua hingga anak-anak.</p>
                    </div>
                </div>
            </div>
        </article>

        @include('warga.materi._footer_slide')
    </div>
</x-layout>
