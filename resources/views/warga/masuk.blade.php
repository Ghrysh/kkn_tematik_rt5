<x-layout judul="Daftar Warga — Sampah Tuntas RW 04">
    @if(session('clear_device_token'))
        <script>try { localStorage.removeItem('pilah_device_token'); } catch {}</script>
    @else
        <script>
            try {
                const t = localStorage.getItem('pilah_device_token');
                if (t && /^[A-Za-z0-9]{20,}$/.test(t)) {
                    window.location.replace(@js(url('/m')) + '/' + encodeURIComponent(t));
                }
            } catch {}
        </script>
    @endif

    <div>
        {{-- Header Ringkas --}}
        <div class="hero-hijau -mx-4 -mt-5 rounded-b-[2rem] px-5 pt-7 pb-14">
            <div class="mx-auto max-w-md flex items-center gap-3.5">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white text-[#156147] shadow-sm">
                    <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-emerald-100">KKN Tematik Unpas · RW {{ config('pilah.wilayah.rw') }}</p>
                    <h1 class="text-xl font-extrabold tracking-tight text-white">Sampah Tuntas {{ config('pilah.wilayah.kelurahan') }}</h1>
                </div>
            </div>
        </div>

        {{-- Form Pendaftaran Warga (Fokus Daftar Saja) --}}
        <section class="relative z-10 -mt-8 kartu backdrop-blur-3xl p-5 sm:p-6 space-y-5 anim-muncul">
            <div>
                <h2 class="text-lg font-extrabold text-[#14201b]">Data Keluarga</h2>
                <p class="mt-0.5 text-sm text-[#546960]">Lengkapi data singkat di bawah ini untuk memulai.</p>
            </div>

            <form method="POST" action="{{ route('warga.daftar') }}" class="space-y-4">
                @csrf

                {{-- Pilih RT 01 - RT 09 --}}
                <fieldset x-data="{ rt: @js(old('rt', '')) }">
                    <legend class="label">Pilih RT</legend>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($daftarRt as $rt)
                            <label
                                class="flex min-h-11 cursor-pointer items-center justify-center rounded-xl border text-sm font-bold transition-all duration-150"
                                :class="rt === @js($rt)
                                    ? 'border-[#156147] bg-[#156147] text-white shadow-xs'
                                    : 'border-white/85 bg-white/65 text-[#2d4038] hover:bg-white'"
                            >
                                <input type="radio" name="rt" value="{{ $rt }}" x-model="rt" class="sr-only" required>
                                <span>RT {{ $rt }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('rt')
                        <p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div>
                    <label for="nama_kk" class="label">Nama lengkap / Kepala Keluarga</label>
                    <input id="nama_kk" name="nama_kk" type="text" required
                           value="{{ old('nama_kk') }}" placeholder="Contoh: Ibu Siti Aminah"
                           class="input">
                    @error('nama_kk')
                        <p class="mt-1 text-sm font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="nomor_rumah" class="label">Nomor rumah</label>
                        <input id="nomor_rumah" name="nomor_rumah" type="text" required
                               value="{{ old('nomor_rumah') }}" placeholder="Contoh: 12A"
                               class="input">
                        @error('nomor_rumah')
                            <p class="mt-1 text-sm font-medium text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="jumlah_anggota" class="label">Jumlah anggota</label>
                        <input id="jumlah_anggota" name="jumlah_anggota" type="number" min="1" max="30" required
                               value="{{ old('jumlah_anggota', 3) }}"
                               class="input tabular-nums">
                        @error('jumlah_anggota')
                            <p class="mt-1 text-sm font-medium text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="label">Alamat / Nama gang</label>
                    <input id="alamat" name="alamat" type="text" required
                           value="{{ old('alamat') }}" placeholder="Contoh: Gg. Nyengseret Kulon No. 12A"
                           class="input">
                    @error('alamat')
                        <p class="mt-1 text-sm font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_hp" class="label">No. WhatsApp <span class="font-normal text-[#546960]">(opsional)</span></label>
                    <input id="no_hp" name="no_hp" type="tel" inputmode="tel"
                           value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                           class="input">
                    @error('no_hp')
                        <p class="mt-1 text-sm font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-utama w-full">
                    <span>Mulai</span>
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </button>
            </form>
        </section>
    </div>
</x-layout>
