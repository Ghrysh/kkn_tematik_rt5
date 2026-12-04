@php
    $w = config('pilah.wilayah');
    $tabAwal = old('nama_kk') ? 'daftar' : 'masuk';
@endphp
<x-layout judul="Masuk Warga - Pilah Sampah RT {{ $w['rt'] }}">
    <div x-data="{ tab: '{{ $tabAwal }}' }">
        {{-- Banner Hero Gradient Hijau --}}
        <div class="hero-hijau -mx-4 -mt-6 rounded-b-[2rem] px-5 pt-8 pb-16 shadow-sm">
            <div class="mx-auto max-w-md flex items-center gap-4">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white text-emerald-800 shadow-md">
                    <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white text-balance">Warga RT {{ $w['rt'] }} Pilah Sampah</h1>
                    <p class="mt-0.5 text-sm text-emerald-100">RW {{ $w['rw'] }}, Kel. {{ $w['kelurahan'] }}, {{ $w['kota'] }}</p>
                </div>
            </div>
        </div>

        <div class="relative mx-auto max-w-md -mt-9 space-y-5">
            {{-- Tab Switcher --}}
            <div class="grid grid-cols-2 gap-1.5 rounded-2xl border border-zinc-200/90 bg-white p-1.5 shadow-sm">
                <button type="button" @click="tab = 'masuk'"
                        :class="tab === 'masuk' ? 'bg-emerald-700 text-white shadow-xs' : 'text-zinc-600 hover:bg-zinc-100'"
                        class="min-h-11 rounded-xl px-3 text-sm font-semibold transition-all duration-150">
                    Sudah punya kartu
                </button>
                <button type="button" @click="tab = 'daftar'"
                        :class="tab === 'daftar' ? 'bg-emerald-700 text-white shadow-xs' : 'text-zinc-600 hover:bg-zinc-100'"
                        class="min-h-11 rounded-xl px-3 text-sm font-semibold transition-all duration-150">
                    Daftar keluarga baru
                </button>
            </div>

            {{-- Tab 1: Masuk dengan QR atau Kode + PIN --}}
            <div x-show="tab === 'masuk'" x-data="qrScanner" class="kartu p-5 sm:p-6 space-y-5 shadow-sm">
                <button type="button" @click="buka()"
                        class="group flex w-full items-center justify-between gap-3 rounded-2xl border-2 border-dashed border-emerald-300 bg-emerald-50/70 p-4 text-left transition-all duration-150 hover:border-emerald-500 hover:bg-emerald-50 active:scale-[0.99]">
                    <div class="flex items-center gap-3.5">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-xs">
                            <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>
                            </svg>
                        </span>
                        <div>
                            <span class="block font-bold text-emerald-950">Scan QR Kartu Warga</span>
                            <span class="block text-xs text-emerald-800">Paling cepat, langsung masuk tanpa ketik</span>
                        </div>
                    </div>
                </button>

                <div class="relative flex items-center">
                    <div class="flex-grow border-t border-zinc-200"></div>
                    <span class="mx-3 shrink-0 text-xs font-medium text-zinc-400">atau ketik kode &amp; PIN</span>
                    <div class="flex-grow border-t border-zinc-200"></div>
                </div>

                <form method="POST" action="{{ route('masuk.kirim') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="kode" class="label">Kode rumah</label>
                        <input id="kode" name="kode" type="text" required
                               value="{{ old('kode') }}"
                               placeholder="Contoh: RT05-001"
                               class="input uppercase font-semibold">
                    </div>

                    <div>
                        <label for="pin" class="label">PIN (4 angka)</label>
                        <input id="pin" name="pin" type="text" inputmode="numeric" maxlength="10" required
                               placeholder="Contoh: 1234"
                               class="input tabular-nums font-semibold">
                    </div>

                    <button type="submit" class="btn-utama w-full">Masuk ke Beranda</button>
                </form>

                <dialog x-ref="dialogQr" @cancel.prevent="tutup()" aria-labelledby="judul-qr"
                        class="m-auto w-full max-w-sm rounded-3xl border border-zinc-200 bg-white p-5 shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <h2 id="judul-qr" class="text-base font-bold text-zinc-900">Arahkan kamera ke QR kartu</h2>
                        <button type="button" @click="tutup()" aria-label="Tutup pemindai QR"
                                class="inline-flex size-9 items-center justify-center rounded-xl text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900">
                            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div id="qr-reader" class="mt-4 overflow-hidden rounded-2xl bg-zinc-900"></div>

                    <p x-show="galat" x-cloak role="alert" class="mt-3 rounded-xl bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-800" x-text="galat"></p>

                    <div class="mt-4 space-y-2">
                        <label class="btn-kedua btn-kecil w-full cursor-pointer">
                            <span>Pilih foto QR dari galeri</span>
                            <input type="file" accept="image/*" capture="environment" @change="scanFoto($event)" class="sr-only">
                        </label>
                        <button type="button" @click="tutup()" class="btn-kedua btn-kecil w-full">Tutup</button>
                    </div>
                </dialog>
            </div>

            {{-- Tab 2: Daftar keluarga baru --}}
            <form x-show="tab === 'daftar'" x-cloak method="POST" action="{{ route('warga.daftar') }}" class="kartu p-5 sm:p-6 space-y-4 shadow-sm">
                @csrf

                <div>
                    <h2 class="text-lg font-bold text-zinc-900">Daftar keluarga baru</h2>
                    <p class="mt-0.5 text-sm text-zinc-600">Belum dapat kartu dari mahasiswa KKN? Daftar di sini untuk langsung membuat kode rumah &amp; PIN.</p>
                </div>

                <div>
                    <label for="nama_kk" class="label">Nama kepala keluarga</label>
                    <input id="nama_kk" name="nama_kk" type="text" required
                           value="{{ old('nama_kk') }}"
                           placeholder="Contoh: Ibu Siti Aminah"
                           class="input">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="nomor_rumah" class="label">Nomor rumah</label>
                        <input id="nomor_rumah" name="nomor_rumah" type="text" required
                               value="{{ old('nomor_rumah') }}"
                               placeholder="Contoh: 12"
                               class="input">
                    </div>

                    <div>
                        <label for="jumlah_anggota" class="label">Anggota keluarga</label>
                        <input id="jumlah_anggota" name="jumlah_anggota" type="number" min="1" max="30" required
                               value="{{ old('jumlah_anggota', 3) }}"
                               class="input tabular-nums">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="label">Alamat rumah</label>
                    <input id="alamat" name="alamat" type="text" required
                           value="{{ old('alamat', 'RT '.$w['rt'].'/RW '.$w['rw'].', Kel. '.$w['kelurahan']) }}"
                           class="input">
                </div>

                <div>
                    <label for="no_hp" class="label">Nomor WhatsApp (opsional)</label>
                    <input id="no_hp" name="no_hp" type="tel"
                           value="{{ old('no_hp') }}"
                           placeholder="08..."
                           class="input tabular-nums">
                </div>

                <button type="submit" class="btn-utama w-full">Daftar &amp; Masuk Sekarang</button>
            </form>

            <p class="pb-4 text-center text-sm text-zinc-600">
                Mahasiswa KKN? <a href="{{ route('admin.masuk') }}" class="tautan">Buka panel petugas</a>
            </p>
        </div>
    </div>
</x-layout>
