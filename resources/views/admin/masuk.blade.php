@php $w = config('pilah.wilayah'); @endphp
<x-layout judul="Masuk Petugas KKN">
    <div>
        <div class="hero-hijau -mx-4 -mt-6 rounded-b-[2rem] px-5 pt-8 pb-16 shadow-sm">
            <div class="mx-auto max-w-sm flex items-center gap-4">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white text-emerald-800 shadow-md">
                    <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-emerald-200">Panel Mahasiswa KKN</p>
                    <h1 class="text-2xl font-bold text-white text-balance">Monitoring RT {{ $w['rt'] }}</h1>
                    <p class="text-xs text-emerald-100">RW {{ $w['rw'] }}, Kel. {{ $w['kelurahan'] }}</p>
                </div>
            </div>
        </div>

        <div class="relative mx-auto max-w-sm -mt-9 space-y-5">
            <form method="POST" action="{{ route('admin.masuk') }}" class="kartu p-6 shadow-md space-y-4">
                @csrf

                <div>
                    <label for="username" class="label">Username petugas</label>
                    <input id="username" name="username" type="text" required autofocus
                           value="{{ old('username') }}" class="input">
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" name="password" type="password" required class="input">
                </div>

                <button type="submit" class="btn-utama w-full">Masuk Dashboard</button>
            </form>

            <p class="text-center text-sm text-zinc-600">
                <a href="{{ route('masuk') }}" class="tautan">Kembali ke halaman warga</a>
            </p>
        </div>
    </div>
</x-layout>
