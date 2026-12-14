@php
    $narasi = [
        'Materi terakhir ini sangat penting untuk keselamatan keluarga dan petugas kebersihan: mengenal sampah B3 dan Residu. Sampah B3 adalah Bahan Berbahaya dan Beracun yang sering ada di rumah tanpa kita sadari.',
        'Contoh sampah B3 rumah tangga adalah baterai bekas, lampu neon rusak, obat kedaluwarsa, kaleng semprot nyamuk, serta pecahan kaca atau jarum. Jangan pernah dibuang sembarangan atau dibakar!',
        'Sementara Residu adalah sampah sisa akhir seperti popok bayi, pembalut, tisu kotor, dan masker bekas. Kita bisa menguranginya dengan memakai lap kain dan botol minum isi ulang. Selamat, Anda siap menyelesaikan semua materi!',
    ];
    $audioSlide = [
        asset('audio/materi-b3-residu-0.mp3'),
        asset('audio/materi-b3-residu-1.mp3'),
        asset('audio/materi-b3-residu-2.mp3'),
    ];
@endphp

<x-layout :judul="$judul . ' — Sampah Tuntas RW 04'" navigasi="warga">
    <div x-data="ceritaMateri(@js($narasi), @js($audioSlide))" class="space-y-5">
        @include('warga.materi._header_slide')

        <article x-show="slide === 0" class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-rose-100 text-rose-800">Waspada B3</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Apa itu Sampah B3 Rumah Tangga?</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                <strong>B3</strong> adalah singkatan dari <em>Bahan Berbahaya dan Beracun</em>. Meski ukurannya kecil, zat kimianya bisa mencemari air tanah dan melukai petugas pengangkut sampah.
            </p>
            <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-4 text-xs text-rose-900 leading-relaxed">
                <strong>Larangan Penting:</strong> Jangan membakar sampah plastik, baterai, atau kaleng aerosol karena asapnya sangat beracun bagi pernapasan!
            </div>
        </article>

        <article x-show="slide === 1" x-cloak class="kartu p-5 space-y-3.5 anim-muncul">
            <span class="badge bg-rose-100 text-rose-800">Cara Aman</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Cara Menangani Sampah B3</h2>
            <ul class="space-y-2.5 text-xs text-zinc-700">
                <li class="rounded-xl border border-rose-200/80 bg-rose-50/40 p-3">
                    <strong class="text-rose-900 block text-sm">Baterai &amp; Elektronik Kecil</strong>
                    Simpan di toples/wadah plastik bertutup khusus B3, jauhkan dari jangkauan anak-anak.
                </li>
                <li class="rounded-xl border border-rose-200/80 bg-rose-50/40 p-3">
                    <strong class="text-rose-900 block text-sm">Lampu Neon &amp; Pecahan Kaca</strong>
                    Bungkus tebal dengan kardus bekas, lakban, dan tulis "AWAS KACA / PECAHAN" agar petugas tidak terluka.
                </li>
                <li class="rounded-xl border border-rose-200/80 bg-rose-50/40 p-3">
                    <strong class="text-rose-900 block text-sm">Obat Kedaluwarsa</strong>
                    Pisahkan dari sampah dapur agar tidak disalahgunakan atau mencemari lingkungan.
                </li>
            </ul>
        </article>

        <article x-show="slide === 2" x-cloak class="kartu p-5 space-y-4 anim-muncul">
            <span class="badge bg-zinc-200 text-zinc-800">Kurangi Residu</span>
            <h2 class="text-lg font-extrabold text-zinc-900">Bijak Mengelola Sampah Residu</h2>
            <p class="text-sm text-zinc-700 leading-relaxed">
                Residu (popok, pembalut, tisu kotor, masker, bungkus sachet) hanya bisa berakhir di TPA. Karena itu, mari kurangi dari sumbernya:
            </p>
            <div class="space-y-2 text-xs text-emerald-900">
                <div class="rounded-xl bg-emerald-50/80 border border-emerald-200 p-3">✓ Gunakan lap kain yang bisa dicuci untuk mengganti sebagian tisu dapur.</div>
                <div class="rounded-xl bg-emerald-50/80 border border-emerald-200 p-3">✓ Bawa tumbler / botol minum sendiri dan wadah makan saat beli jajan.</div>
                <div class="rounded-xl bg-emerald-50/80 border border-emerald-200 p-3">✓ Bersihkan kotoran pada popok di kloset sebelum dibungkus rapat ke kantong residu.</div>
            </div>
        </article>

        @include('warga.materi._footer_slide')
    </div>
</x-layout>
