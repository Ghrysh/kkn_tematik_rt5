@php $w = config('pilah.wilayah'); @endphp
<x-layout judul="Masuk Petugas KKN RW {{ $w['rw'] }}">
    <div>
        <div class="hero-hijau -mx-4 -mt-5 rounded-b-[2rem] px-5 pt-8 pb-16">
            <div class="mx-auto max-w-sm flex items-center gap-4">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white text-[#156147] shadow-md">
                    <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-emerald-100">Panel Mahasiswa KKN</p>
                    <h1 class="text-2xl font-extrabold text-white text-balance">Monitoring RW {{ $w['rw'] }}</h1>
                    <p class="text-xs text-emerald-100/90">Kel. {{ $w['kelurahan'] }}, Kec. {{ $w['kecamatan'] }}</p>
                </div>
            </div>
        </div>

        <div class="relative z-10 mx-auto max-w-sm -mt-9">
            <form method="POST" action="{{ route('admin.masuk') }}" class="kartu backdrop-blur-3xl p-6 space-y-4">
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
        </div>
    </div>
</x-layout>
