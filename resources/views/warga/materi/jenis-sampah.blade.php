<x-materi :slug="$slug" :judul="$judul" :urutan="$urutan" :total="$total" :berikut="$berikut" :sudahPaham="$sudahPaham">
    <p>Sampah di rumah dibagi menjadi 3 kelompok utama agar mudah diolah dan tidak menumpuk di tempat pembuangan akhir.</p>

    <div class="space-y-3">
        <div class="rounded-lg border border-zinc-200 p-4">
            <h2 class="font-semibold text-zinc-900">1. Sampah organik (mudah membusuk)</h2>
            <p class="mt-1 text-sm text-zinc-700">Sisa makanan, potongan sayur, kulit buah, daun kering, ampas kopi/teh, cangkang telur.</p>
        </div>

        <div class="rounded-lg border border-zinc-200 p-4">
            <h2 class="font-semibold text-zinc-900">2. Sampah anorganik (bisa didaur ulang)</h2>
            <p class="mt-1 text-sm text-zinc-700">Botol dan gelas plastik, kardus, kertas, koran, kaleng, botol kaca, minyak jelantah.</p>
        </div>

        <div class="rounded-lg border border-zinc-200 p-4">
            <h2 class="font-semibold text-zinc-900">3. Sampah residu (tidak bisa didaur ulang)</h2>
            <p class="mt-1 text-sm text-zinc-700">Popok sekali pakai, pembalut, tisu bekas, puntung rokok, styrofoam, bungkus makanan yang kotor.</p>
        </div>
    </div>
</x-materi>
