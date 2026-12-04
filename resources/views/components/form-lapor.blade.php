@props([
    'aksi',
    'kembali',
    'laporan' => null,
    'tanggal' => null,
    'keluarga' => null,
])

@php
    $tgl = old('tanggal', $laporan?->tanggal?->format('Y-m-d') ?? ($tanggal?->format('Y-m-d') ?? today()->format('Y-m-d')));
    $statusAwal = old('status_pilah', $laporan?->status_pilah ?? 'ya');
    $cara = old('cara_ukur', $laporan?->cara_ukur ?? 'perkiraan');
    $wadah = config('pilah.wadah');
    $wadahPendek = [
        'kosong' => 'Tidak ada',
        'kresek_kecil' => 'Kresek kecil (4,5L)',
        'kresek_sedang' => 'Sedang / Ember 10L',
        'kresek_besar' => 'Besar / Ember 20L',
        'kresek_jumbo' => 'Jumbo / Ember 30L',
    ];
    $isiPendek = [
        '0.25' => '1/4 isi',
        '0.5' => 'Setengah',
        '1' => 'Penuh',
    ];
    $jenisLabel = [
        'organik' => [
            'judul' => 'Sampah Organik',
            'contoh' => 'Sisa nasi, sayur, buah, daun',
            'kartu' => 'border-emerald-200/90 bg-emerald-50/40',
            'badge' => 'bg-emerald-600 text-white',
            'aktif' => 'border-emerald-600 bg-emerald-600 text-white shadow-2xs',
        ],
        'anorganik' => [
            'judul' => 'Sampah Anorganik',
            'contoh' => 'Botol plastik, kardus, kertas, kaleng',
            'kartu' => 'border-teal-200/90 bg-teal-50/40',
            'badge' => 'bg-teal-600 text-white',
            'aktif' => 'border-teal-600 bg-teal-600 text-white shadow-2xs',
        ],
        'residu' => [
            'judul' => 'Sampah Residu',
            'contoh' => 'Popok, pembalut, tisu, bungkus kotor',
            'kartu' => 'border-zinc-200 bg-zinc-50/80',
            'badge' => 'bg-zinc-600 text-white',
            'aktif' => 'border-zinc-700 bg-zinc-700 text-white shadow-2xs',
        ],
    ];
    $awal = [
        'cara' => $cara,
        'wadah' => $wadah,
        'kg' => [
            'organik' => old('organik_kg', $laporan?->organik_kg ?? 0),
            'anorganik' => old('anorganik_kg', $laporan?->anorganik_kg ?? 0),
            'residu' => old('residu_kg', $laporan?->residu_kg ?? 0),
        ],
    ];
@endphp

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data"
      x-data='lapor(@json($awal))'
      class="space-y-5">
    @csrf

    {{-- Tanggal & Status Pilah --}}
    <div class="kartu p-5 space-y-5">
        <div>
            <label for="tanggal" class="label">Tanggal laporan</label>
            <input id="tanggal" name="tanggal" type="date"
                   value="{{ $tgl }}"
                   min="{{ now()->subDays(30)->format('Y-m-d') }}"
                   max="{{ today()->format('Y-m-d') }}"
                   class="input tabular-nums font-medium" required>
        </div>

        <fieldset class="space-y-2.5" x-data="{ st: '{{ $statusAwal }}' }">
            <legend class="label">Apakah sampah hari ini sudah dipilah?</legend>
            <div class="grid grid-cols-3 gap-2">
                <label class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-2xl border-2 p-3 text-center transition-all duration-150"
                       :class="st === 'ya' ? 'border-emerald-600 bg-emerald-50 text-emerald-950 shadow-2xs' : 'border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50'">
                    <input type="radio" name="status_pilah" value="ya" x-model="st" class="sr-only" required>
                    <span class="flex size-9 items-center justify-center rounded-xl"
                          :class="st === 'ya' ? 'bg-emerald-600 text-white' : 'bg-zinc-100 text-zinc-500'">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    <span class="text-xs font-bold leading-tight">Sudah dipilah</span>
                </label>

                <label class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-2xl border-2 p-3 text-center transition-all duration-150"
                       :class="st === 'sebagian' ? 'border-teal-600 bg-teal-50 text-teal-950 shadow-2xs' : 'border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50'">
                    <input type="radio" name="status_pilah" value="sebagian" x-model="st" class="sr-only">
                    <span class="flex size-9 items-center justify-center rounded-xl"
                          :class="st === 'sebagian' ? 'bg-teal-600 text-white' : 'bg-zinc-100 text-zinc-500'">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 3v18"/></svg>
                    </span>
                    <span class="text-xs font-bold leading-tight">Sebagian</span>
                </label>

                <label class="flex cursor-pointer flex-col items-center justify-center gap-1.5 rounded-2xl border-2 p-3 text-center transition-all duration-150"
                       :class="st === 'tidak' ? 'border-zinc-700 bg-zinc-100 text-zinc-950 shadow-2xs' : 'border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50'">
                    <input type="radio" name="status_pilah" value="tidak" x-model="st" class="sr-only">
                    <span class="flex size-9 items-center justify-center rounded-xl"
                          :class="st === 'tidak' ? 'bg-zinc-700 text-white' : 'bg-zinc-100 text-zinc-500'">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </span>
                    <span class="text-xs font-bold leading-tight">Belum dipilah</span>
                </label>
            </div>
        </fieldset>
    </div>

    {{-- Cara Ukur Toggle --}}
    <div class="kartu p-5 space-y-4">
        <div class="flex items-center justify-between gap-2">
            <span class="label mb-0">Takaran berat sampah</span>
            <div class="inline-flex rounded-xl border border-zinc-200 bg-zinc-100 p-1 text-xs font-semibold">
                <label class="cursor-pointer rounded-lg px-2.5 py-1.5 transition-colors"
                       :class="cara === 'perkiraan' ? 'bg-white text-emerald-800 shadow-2xs' : 'text-zinc-600'">
                    <input type="radio" name="cara_ukur" value="perkiraan" x-model="cara" class="sr-only">
                    Ukuran kantong
                </label>
                <label class="cursor-pointer rounded-lg px-2.5 py-1.5 transition-colors"
                       :class="cara === 'timbang' ? 'bg-white text-emerald-800 shadow-2xs' : 'text-zinc-600'">
                    <input type="radio" name="cara_ukur" value="timbang" x-model="cara" class="sr-only">
                    Timbangan (kg)
                </label>
            </div>
        </div>

        {{-- 3 Kartu Jenis Sampah --}}
        <div class="space-y-3.5">
            @foreach($jenisLabel as $kode => $info)
                <div class="rounded-2xl border {{ $info['kartu'] }} p-4 space-y-3.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-xl text-xs font-bold {{ $info['badge'] }}">
                                {{ strtoupper(substr($kode, 0, 1)) }}
                            </span>
                            <div>
                                <p class="font-bold text-zinc-900 leading-tight">{{ $info['judul'] }}</p>
                                <p class="text-xs text-zinc-600">{{ $info['contoh'] }}</p>
                            </div>
                        </div>
                        <span class="rounded-lg bg-white px-2.5 py-1 text-xs font-bold text-zinc-900 shadow-2xs tabular-nums">
                            <span x-text="tampil(berat('{{ $kode }}'))"></span> kg
                        </span>
                    </div>

                    {{-- Mode Perkiraan Wadah (Tombol Chip Interaktif) --}}
                    <div x-show="cara === 'perkiraan'" class="space-y-3">
                        <input type="hidden" name="{{ $kode }}_wadah" :value="jenisWadah['{{ $kode }}']">
                        <input type="hidden" name="{{ $kode }}_isi" :value="isi['{{ $kode }}']">
                        <input type="hidden" name="{{ $kode }}_jumlah" :value="jumlah['{{ $kode }}']">

                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Pilih wadah {{ $info['judul'] }}">
                            @foreach($wadahPendek as $wk => $wlabel)
                                <button type="button"
                                        @click="jenisWadah['{{ $kode }}'] = '{{ $wk }}'"
                                        :class="jenisWadah['{{ $kode }}'] === '{{ $wk }}' ? '{{ $info['aktif'] }}' : 'border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50'"
                                        class="min-h-9 rounded-xl border px-3 text-xs font-semibold transition-all duration-150">
                                    {{ $wlabel }}
                                </button>
                            @endforeach
                        </div>

                        <div x-show="jenisWadah['{{ $kode }}'] !== 'kosong'" class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <div class="inline-flex rounded-xl border border-zinc-200 bg-white p-1">
                                @foreach($isiPendek as $ik => $ilabel)
                                    <button type="button"
                                            @click="isi['{{ $kode }}'] = '{{ $ik }}'"
                                            :class="isi['{{ $kode }}'] === '{{ $ik }}' ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:text-zinc-900'"
                                            class="rounded-lg px-2.5 py-1 text-xs font-semibold transition-colors">
                                        {{ $ilabel }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-2 py-1">
                                <button type="button" @click="jumlah['{{ $kode }}'] = Math.max(1, (jumlah['{{ $kode }}'] || 1) - 1)"
                                        aria-label="Kurangi jumlah kantong"
                                        class="flex size-7 items-center justify-center rounded-lg bg-zinc-100 font-bold text-zinc-700 hover:bg-zinc-200">-</button>
                                <span class="min-w-12 text-center text-xs font-bold text-zinc-900 tabular-nums"><span x-text="jumlah['{{ $kode }}']"></span> bh</span>
                                <button type="button" @click="jumlah['{{ $kode }}'] = Math.min(10, (jumlah['{{ $kode }}'] || 1) + 1)"
                                        aria-label="Tambah jumlah kantong"
                                        class="flex size-7 items-center justify-center rounded-lg bg-zinc-100 font-bold text-zinc-700 hover:bg-zinc-200">+</button>
                            </div>
                        </div>
                    </div>

                    {{-- Mode Timbangan Langsung --}}
                    <div x-show="cara === 'timbang'" x-cloak>
                        <label for="{{ $kode }}_kg" class="sr-only">Berat {{ $info['judul'] }} (kg)</label>
                        <div class="flex items-center gap-2">
                            <input id="{{ $kode }}_kg" name="{{ $kode }}_kg" type="number" step="0.01" min="0" max="100" x-model="kg['{{ $kode }}']" class="input bg-white tabular-nums font-semibold">
                            <span class="text-sm font-bold text-zinc-700">kg</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Ringkasan Total --}}
        <div class="rounded-2xl bg-emerald-800 px-4 py-3.5 text-white flex items-center justify-between">
            <span class="text-sm font-medium text-emerald-100">Total sampah hari ini</span>
            <span class="text-lg font-bold text-white tabular-nums"><span x-text="tampil(total())"></span> kg</span>
        </div>
    </div>

    {{-- Foto & Catatan --}}
    <div class="kartu p-5 space-y-4">
        <div>
            <label for="foto" class="label">Foto tempat sampah (opsional)</label>
            <input id="foto" name="foto" type="file" accept="image/*" class="block w-full text-sm text-zinc-600 file:mr-3 file:min-h-10 file:rounded-xl file:border file:border-emerald-200 file:bg-emerald-50 file:px-3.5 file:font-semibold file:text-emerald-900 hover:file:bg-emerald-100">
            @if($laporan?->foto)
                <p class="mt-2 text-xs text-zinc-600">Foto sebelumnya sudah tersimpan. Pilih foto baru jika ingin mengganti.</p>
            @endif
        </div>

        <div>
            <label for="catatan" class="label">Catatan atau kendala (opsional)</label>
            <textarea id="catatan" name="catatan" rows="2" class="input py-2.5" placeholder="Contoh: petugas pengangkut belum lewat">{{ old('catatan', $laporan?->catatan) }}</textarea>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-between">
        <a href="{{ $kembali }}" class="btn-kedua">Kembali</a>
        <button type="submit" class="btn-utama sm:min-w-48">Kirim Laporan</button>
    </div>
</form>
