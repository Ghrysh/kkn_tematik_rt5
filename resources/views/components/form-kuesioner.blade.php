@props([
    'aksi',
    'kembali',
    'keluarga',
    'jenis',
    'isian' => null,
])

@php
    $bagian = config('pilah.bagian');
    $skala = config('pilah.skala');
    $pendidikan = config('pilah.pendidikan');
    $terbuka = config('pilah.terbuka');
    $langkahTotal = count($bagian) + 2;
@endphp

<form method="POST" action="{{ $aksi }}"
      x-data="kuesioner({{ $langkahTotal }})"
      class="space-y-5">
    @csrf

    {{-- Progress Bar --}}
    <div x-ref="atas" class="kartu p-4 space-y-2">
        <div class="flex items-center justify-between text-xs font-semibold text-zinc-600 tabular-nums">
            <span>Langkah <span x-text="langkah + 1"></span> dari {{ $langkahTotal }}</span>
            <span class="text-emerald-700" x-text="Math.round(((langkah + 1) / {{ $langkahTotal }}) * 100) + '%'"></span>
        </div>
        <div class="h-2.5 w-full overflow-hidden rounded-full bg-zinc-100">
            <div class="h-full rounded-full bg-emerald-600 transition-[width] duration-200"
                 :style="'width: ' + Math.round(((langkah + 1) / {{ $langkahTotal }}) * 100) + '%'"></div>
        </div>
    </div>

    <div x-show="pesan" x-cloak role="alert" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-900" x-text="pesan"></div>

    {{-- Langkah 0: Identitas responden --}}
    <div x-show="langkah === 0" x-ref="langkah0" class="kartu p-5 sm:p-6 space-y-4">
        <h2 class="text-lg font-bold text-zinc-900">Identitas responden</h2>

        <div>
            <label for="nama_responden" class="label">Nama lengkap</label>
            <input id="nama_responden" name="nama_responden" type="text" required
                   value="{{ old('nama_responden', $isian?->nama_responden ?? $keluarga->nama_kk) }}"
                   class="input">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="usia" class="label">Usia (tahun)</label>
                <input id="usia" name="usia" type="number" min="10" max="110"
                       value="{{ old('usia', $isian?->usia) }}"
                       class="input tabular-nums">
            </div>

            <div>
                <label for="pendidikan" class="label">Pendidikan</label>
                <select id="pendidikan" name="pendidikan" class="input">
                    <option value="">Pilih</option>
                    @foreach($pendidikan as $p)
                        <option value="{{ $p }}" @selected(old('pendidikan', $isian?->pendidikan) === $p)>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="pekerjaan" class="label">Pekerjaan</label>
            <input id="pekerjaan" name="pekerjaan" type="text"
                   value="{{ old('pekerjaan', $isian?->pekerjaan) }}"
                   class="input">
        </div>

        <div class="rounded-xl bg-emerald-50/70 px-4 py-3 text-xs text-emerald-950">
            Wilayah: <strong>{{ $keluarga->rumah->label_rt }} / RW {{ config('pilah.wilayah.rw') }}</strong> · Alamat: <strong>{{ $keluarga->alamat }}</strong> · Anggota: <strong class="tabular-nums">{{ $keluarga->jumlah_anggota }} orang</strong>
        </div>
    </div>

    {{-- Langkah 1..8: Bagian A..H dengan tombol skala 1-5 & voice-over opsional --}}
    @foreach($bagian as $kode => $b)
        @php $idx = $loop->iteration; @endphp
        <div x-show="langkah === {{ $idx }}" x-cloak x-ref="langkah{{ $idx }}" class="space-y-4">
            <div class="hero-hijau rounded-3xl px-5 py-4">
                <p class="text-xs font-semibold text-emerald-100">Bagian {{ $kode }}</p>
                <h2 class="text-lg font-extrabold tracking-tight text-balance">{{ $b['judul'] }}</h2>
            </div>

            @foreach($b['soal'] as $no => $teks)
                @php $terpilih = (int) old("jawaban.$no", $isian?->nilai($no) ?? 0); @endphp
                <fieldset data-wajib x-data="{ v: {{ $terpilih }} }" class="kartu p-4 sm:p-5 space-y-3.5">
                    <div class="flex items-start justify-between gap-2">
                        <legend class="text-sm sm:text-base font-semibold text-zinc-900 text-pretty leading-snug">
                            <span class="mr-1 inline-flex size-6 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-800 tabular-nums">{{ $no }}</span>
                            {{ $teks }}
                        </legend>
                        <button
                            type="button"
                            @click="$store.audio.toggleBicara(@js($teks), 'soal-' + {{ $no }}, @js(asset("audio/soal-{$no}.mp3")))"
                            aria-label="Bacakan pernyataan nomor {{ $no }}"
                            class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8.5a5 5 0 010 7"/>
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-5 gap-2">
                        @foreach($skala as $nilai => $ket)
                            <label class="flex min-h-12 cursor-pointer flex-col items-center justify-center rounded-xl border-2 font-bold tabular-nums transition-all duration-150"
                                   :class="v === {{ $nilai }}
                                       ? ({{ $nilai }} >= 4 ? 'border-emerald-600 bg-emerald-600 text-white shadow-xs scale-[1.02]' : ({{ $nilai }} === 3 ? 'border-emerald-400 bg-emerald-100 text-emerald-950 shadow-xs scale-[1.02]' : 'border-zinc-700 bg-zinc-700 text-white shadow-xs scale-[1.02]'))
                                       : 'border-zinc-200 bg-zinc-50/70 text-zinc-700 hover:border-emerald-300 hover:bg-white'">
                                <input type="radio" name="jawaban[{{ $no }}]" value="{{ $nilai }}" x-model.number="v" class="sr-only">
                                <span class="text-base">{{ $nilai }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between text-[11px] font-medium text-zinc-500">
                        <span>1 · Sangat tidak setuju</span>
                        <span x-show="v > 0" class="font-semibold text-emerald-800" x-text="({1:'Sangat tidak setuju',2:'Tidak setuju',3:'Netral',4:'Setuju',5:'Sangat setuju'})[v]"></span>
                        <span>5 · Sangat setuju</span>
                    </div>
                </fieldset>
            @endforeach
        </div>
    @endforeach

    {{-- Langkah terakhir: 2 pertanyaan terbuka --}}
    @php $akhir = count($bagian) + 1; @endphp
    <div x-show="langkah === {{ $akhir }}" x-cloak x-ref="langkah{{ $akhir }}" class="kartu p-5 sm:p-6 space-y-5">
        <div>
            <h2 class="text-lg font-bold text-zinc-900">Masukan &amp; Harapan</h2>
            <p class="text-xs text-zinc-600">Ceritakan singkat kebutuhan di lingkungan Bapak/Ibu (opsional).</p>
        </div>

        @foreach($terbuka as $kolom => $tanya)
            <div>
                <label for="{{ $kolom }}" class="label text-pretty">{{ $tanya }}</label>
                <textarea id="{{ $kolom }}" name="{{ $kolom }}" rows="3" class="input py-2.5">{{ old($kolom, $isian?->$kolom) }}</textarea>
            </div>
        @endforeach
    </div>

    <div class="flex items-center justify-between gap-3 pt-1">
        <div>
            <a x-show="langkah === 0" href="{{ $kembali }}" class="btn-kedua">Batal</a>
            <button x-show="langkah > 0" x-cloak type="button" @click="kembali()" class="btn-kedua">Sebelumnya</button>
        </div>
        <div>
            <button x-show="langkah < jumlahLangkah - 1" type="button" @click="lanjut()" class="btn-utama min-w-32">Lanjut</button>
            <button x-show="langkah === jumlahLangkah - 1" x-cloak type="submit" class="btn-utama">Simpan Jawaban</button>
        </div>
    </div>
</form>
