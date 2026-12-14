{{-- Panggung Animasi Stop-Motion 5 Adegan Tersinkronisasi dengan Voice-Over --}}
<div class="relative flex h-full w-full items-center justify-center overflow-hidden bg-gradient-to-b from-emerald-50 via-white to-emerald-100/80 select-none">
    {{-- Latar tanah hijau lembut di bawah panggung --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/4 bg-gradient-to-t from-emerald-200/70 to-transparent"></div>

    {{-- ================= ADEGAN 0: KENAPA HARUS DIPILAH? ================= --}}
    <div x-show="indeks === 0" class="relative flex h-full w-full items-center justify-center p-4">
        {{-- Fase 0: >50% sampah rumah tangga adalah sisa dapur --}}
        <svg x-show="fase === 0" viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- Rumah sederhana Bandung --}}
            <g class="anim-stop-goyang">
                <polygon points="48,118 112,68 176,118" fill="#059669" stroke="#064e3b" stroke-width="3" stroke-linejoin="round"/>
                <rect x="62" y="118" width="100" height="72" rx="6" fill="#ffffff" stroke="#064e3b" stroke-width="3"/>
                <rect x="98" y="146" width="28" height="44" rx="4" fill="#a7f3d0" stroke="#064e3b" stroke-width="2.5"/>
                <rect x="72" y="132" width="18" height="18" rx="3" fill="#d1fae5" stroke="#064e3b" stroke-width="2"/>
                <rect x="134" y="132" width="18" height="18" rx="3" fill="#d1fae5" stroke="#064e3b" stroke-width="2"/>
            </g>
            {{-- Diagram 50%+ Organik Dapur --}}
            <g transform="translate(215, 76)">
                <circle cx="52" cy="52" r="46" fill="#ecfdf5" stroke="#065f46" stroke-width="3"/>
                <path d="M52 52 L52 6 A46 46 0 1 1 20 85 Z" fill="#10b981" stroke="#065f46" stroke-width="2.5"/>
                <text x="52" y="56" text-anchor="middle" fill="#064e3b" font-size="18" font-weight="800">50%+</text>
                <text x="52" y="114" text-anchor="middle" fill="#065f46" font-size="12" font-weight="700">Sisa Dapur</text>
            </g>
            {{-- Potongan sayur & buah stop-motion jatuh --}}
            <g class="anim-stop-jatuh">
                <circle cx="242" cy="54" r="9" fill="#34d399" stroke="#065f46" stroke-width="2"/>
                <path d="M242 45 C244 39, 249 38, 250 42" stroke="#065f46" stroke-width="2" stroke-linecap="round"/>
            </g>
            <g class="anim-stop-jatuh-2">
                <ellipse cx="288" cy="48" rx="10" ry="6" fill="#6ee7b7" stroke="#065f46" stroke-width="2"/>
            </g>
        </svg>

        {{-- Fase 1: Jika dicampur -> bau, lalat, menumpuk --}}
        <svg x-show="fase === 1" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- Kantong sampah tercampur bergoyang --}}
            <g class="anim-stop-goyang">
                <path d="M135 190 C120 190, 118 135, 146 112 L138 96 L180 100 L222 96 L214 112 C242 135, 240 190, 225 190 Z" fill="#71717a" stroke="#27272a" stroke-width="3" stroke-linejoin="round"/>
                <path d="M148 112 Q180 122 212 112" stroke="#27272a" stroke-width="3" stroke-linecap="round"/>
                <text x="180" y="158" text-anchor="middle" fill="#f4f4f5" font-size="13" font-weight="800">TERCAMPUR</text>
            </g>
            {{-- Garis bau naik stop-motion --}}
            <g class="anim-stop-bau" stroke="#52525b" stroke-width="3" stroke-linecap="round">
                <path d="M145 86 Q137 72 146 60 Q154 48 145 36"/>
                <path d="M180 82 Q172 68 181 56 Q189 44 180 32"/>
                <path d="M215 86 Q207 72 216 60 Q224 48 215 36"/>
            </g>
            {{-- Lalat beterbangan stop-motion --}}
            <g class="anim-stop-lalat">
                <circle cx="115" cy="88" r="4.5" fill="#18181b"/>
                <ellipse cx="111" cy="84" rx="4" ry="2.2" fill="#e4e4e7" stroke="#27272a" stroke-width="1"/>
                <ellipse cx="119" cy="84" rx="4" ry="2.2" fill="#e4e4e7" stroke="#27272a" stroke-width="1"/>
            </g>
            <g class="anim-stop-lalat" style="animation-delay: 0.45s">
                <circle cx="246" cy="96" r="4.5" fill="#18181b"/>
                <ellipse cx="242" cy="92" rx="4" ry="2.2" fill="#e4e4e7" stroke="#27272a" stroke-width="1"/>
                <ellipse cx="250" cy="92" rx="4" ry="2.2" fill="#e4e4e7" stroke="#27272a" stroke-width="1"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#3f3f46" font-size="13" font-weight="800">Bau, Lalat, &amp; Menumpuk</text>
        </svg>

        {{-- Fase 2: RW 04 Bersih, Hijau, Sehat --}}
        <svg x-show="fase >= 2" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- Rumah bersih + tanaman tumbuh --}}
            <polygon points="82,116 146,66 210,116" fill="#059669" stroke="#064e3b" stroke-width="3" stroke-linejoin="round"/>
            <rect x="96" y="116" width="100" height="72" rx="6" fill="#ffffff" stroke="#064e3b" stroke-width="3"/>
            <rect x="132" y="144" width="28" height="44" rx="4" fill="#6ee7b7" stroke="#064e3b" stroke-width="2.5"/>
            {{-- Pot tanaman subur --}}
            <g class="anim-stop-tumbuh">
                <path d="M235 188 L242 162 L272 162 L279 188 Z" fill="#047857" stroke="#064e3b" stroke-width="2.5"/>
                <path d="M257 162 C257 140, 232 135, 235 124 C238 114, 255 125, 257 142" fill="#34d399" stroke="#064e3b" stroke-width="2.5"/>
                <path d="M257 162 C257 136, 284 132, 281 120 C278 110, 260 124, 257 142" fill="#10b981" stroke="#064e3b" stroke-width="2.5"/>
            </g>
            {{-- Kilau bersih --}}
            <g class="anim-stop-kilau" fill="#10b981">
                <path d="M62 72 L66 60 L70 72 L82 76 L70 80 L66 92 L62 80 L50 76 Z"/>
            </g>
            <g class="anim-stop-kilau" style="animation-delay: 0.5s" fill="#059669">
                <path d="M288 64 L291 54 L294 64 L304 67 L294 70 L291 80 L288 70 L278 67 Z"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="14" font-weight="800">RW 04 Bersih, Hijau &amp; Sehat!</text>
        </svg>
    </div>

    {{-- ================= ADEGAN 1: KENALI 4 JENIS SAMPAH ================= --}}
    <div x-show="indeks === 1" x-cloak class="relative flex h-full w-full items-center justify-center p-4">
        <svg viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- 4 Tempat Sampah: yang aktif sesuai fase langsung membesar & menerima benda jatuh --}}
            {{-- 1. ORGANIK --}}
            <g :class="fase === 0 ? 'opacity-100' : 'opacity-40'" class="transition-opacity duration-300">
                <g x-show="fase === 0" class="anim-stop-jatuh">
                    <circle cx="52" cy="78" r="10" fill="#34d399" stroke="#064e3b" stroke-width="2.2"/>
                    <path d="M52 68 C55 61, 61 61, 62 66" stroke="#064e3b" stroke-width="2"/>
                </g>
                <g :class="fase === 0 ? 'anim-stop-goyang' : ''">
                    <rect x="20" y="114" width="64" height="72" rx="10" fill="#10b981" stroke="#064e3b" stroke-width="3"/>
                    <rect x="14" y="104" width="76" height="12" rx="5" fill="#059669" stroke="#064e3b" stroke-width="2.5"/>
                    <text x="52" y="156" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="800">ORGANIK</text>
                </g>
            </g>

            {{-- 2. ANORGANIK --}}
            <g :class="fase === 1 ? 'opacity-100' : 'opacity-40'" class="transition-opacity duration-300">
                <g x-show="fase === 1" class="anim-stop-jatuh">
                    <rect x="130" y="64" width="16" height="24" rx="4" fill="#99f6e4" stroke="#115e59" stroke-width="2.2"/>
                    <rect x="134" y="59" width="8" height="5" rx="1" fill="#0f766e"/>
                </g>
                <g :class="fase === 1 ? 'anim-stop-goyang' : ''">
                    <rect x="106" y="114" width="64" height="72" rx="10" fill="#0d9488" stroke="#134e4a" stroke-width="3"/>
                    <rect x="100" y="104" width="76" height="12" rx="5" fill="#0f766e" stroke="#134e4a" stroke-width="2.5"/>
                    <text x="138" y="156" text-anchor="middle" fill="#ffffff" font-size="10" font-weight="800">ANORGANIK</text>
                </g>
            </g>

            {{-- 3. B3 --}}
            <g :class="fase === 2 ? 'opacity-100' : 'opacity-40'" class="transition-opacity duration-300">
                <g x-show="fase === 2" class="anim-stop-jatuh">
                    <rect x="214" y="68" width="18" height="20" rx="3" fill="#fda4af" stroke="#881337" stroke-width="2.2"/>
                    <rect x="219" y="64" width="8" height="4" fill="#881337"/>
                </g>
                <g :class="fase === 2 ? 'anim-stop-goyang' : ''">
                    <rect x="191" y="114" width="64" height="72" rx="10" fill="#e11d48" stroke="#881337" stroke-width="3"/>
                    <rect x="185" y="104" width="76" height="12" rx="5" fill="#be123c" stroke="#881337" stroke-width="2.5"/>
                    <text x="223" y="156" text-anchor="middle" fill="#ffffff" font-size="12" font-weight="800">B3</text>
                </g>
            </g>

            {{-- 4. RESIDU --}}
            <g :class="fase >= 3 ? 'opacity-100' : 'opacity-40'" class="transition-opacity duration-300">
                <g x-show="fase >= 3" class="anim-stop-jatuh">
                    <rect x="298" y="68" width="20" height="18" rx="5" fill="#e4e4e7" stroke="#3f3f46" stroke-width="2.2"/>
                </g>
                <g :class="fase >= 3 ? 'anim-stop-goyang' : ''">
                    <rect x="276" y="114" width="64" height="72" rx="10" fill="#52525b" stroke="#27272a" stroke-width="3"/>
                    <rect x="270" y="104" width="76" height="12" rx="5" fill="#3f3f46" stroke="#27272a" stroke-width="2.5"/>
                    <text x="308" y="156" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="800">RESIDU</text>
                </g>
            </g>

            {{-- Label penjelas bawah --}}
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800"
                  x-text="['Organik: Sisa nasi, sayur & buah', 'Anorganik: Botol, kardus & kaleng', 'B3: Baterai bekas & lampu rusak', 'Residu: Popok & tisu kotor'][fase] || ''"></text>
        </svg>
    </div>

    {{-- ================= ADEGAN 2: CARA PRAKTIS DI DAPUR ================= --}}
    <div x-show="indeks === 2" x-cloak class="relative flex h-full w-full items-center justify-center p-4">
        {{-- Fase 0: 3 Wadah Sederhana di Dapur --}}
        <svg x-show="fase === 0" viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            <g class="anim-stop-goyang">
                <rect x="34" y="102" width="76" height="82" rx="10" fill="#10b981" stroke="#064e3b" stroke-width="3"/>
                <rect x="28" y="90" width="88" height="14" rx="5" fill="#059669" stroke="#064e3b" stroke-width="2.5"/>
                <text x="72" y="148" text-anchor="middle" fill="#fff" font-size="11" font-weight="800">EMBER</text>
                <text x="72" y="162" text-anchor="middle" fill="#d1fae5" font-size="9" font-weight="700">Organik</text>
            </g>
            <g class="anim-stop-goyang" style="animation-delay: 0.3s">
                <rect x="142" y="108" width="78" height="76" rx="6" fill="#0d9488" stroke="#134e4a" stroke-width="3"/>
                <path d="M142 126 H220" stroke="#99f6e4" stroke-width="2.5"/>
                <text x="181" y="152" text-anchor="middle" fill="#fff" font-size="11" font-weight="800">KARDUS</text>
                <text x="181" y="166" text-anchor="middle" fill="#ccfbf1" font-size="9" font-weight="700">Anorganik</text>
            </g>
            <g class="anim-stop-goyang" style="animation-delay: 0.6s">
                <path d="M258 184 C250 184, 250 132, 266 116 L262 104 L288 108 L314 104 L310 116 C326 132, 326 184, 318 184 Z" fill="#52525b" stroke="#27272a" stroke-width="3"/>
                <text x="288" y="154" text-anchor="middle" fill="#fff" font-size="10" font-weight="800">KANTONG</text>
                <text x="288" y="167" text-anchor="middle" fill="#e4e4e7" font-size="9" font-weight="700">Residu</text>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Pakai Wadah yang Ada di Rumah!</text>
        </svg>

        {{-- Fase 1: Tiriskan kuah makanan --}}
        <svg x-show="fase === 1" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- Saringan dapur --}}
            <g class="anim-stop-goyang">
                <path d="M126 98 H234 C232 132, 210 144, 180 144 C150 144, 128 132, 126 98 Z" fill="#d1fae5" stroke="#065f46" stroke-width="3"/>
                <path d="M234 102 H276" stroke="#065f46" stroke-width="5" stroke-linecap="round"/>
                <circle cx="162" cy="116" r="7" fill="#34d399" stroke="#065f46" stroke-width="2"/>
                <circle cx="192" cy="118" r="8" fill="#10b981" stroke="#065f46" stroke-width="2"/>
            </g>
            {{-- Tetes air kuah jatuh --}}
            <g class="anim-stop-tetes" fill="#0d9488">
                <path d="M162 152 C162 152, 156 162, 162 166 C168 162, 162 152, 162 152 Z"/>
                <path d="M196 156 C196 156, 190 166, 196 170 C202 166, 196 156, 196 156 Z"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Tiriskan Kuah Agar Tidak Bau</text>
        </svg>

        {{-- Fase 2: Bilas botol bekas sampai bersih berkilau --}}
        <svg x-show="fase >= 2" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- Keran air --}}
            <path d="M110 58 H172 C182 58, 186 64, 186 74 V82" stroke="#065f46" stroke-width="8" stroke-linecap="round" fill="none"/>
            {{-- Air mengalir stop-motion --}}
            <g class="anim-stop-tetes" fill="#14b8a6">
                <rect x="182" y="88" width="7" height="16" rx="3.5"/>
                <rect x="182" y="110" width="7" height="14" rx="3.5"/>
            </g>
            {{-- Botol plastik bersih berkilau --}}
            <g class="anim-stop-goyang">
                <rect x="164" y="132" width="42" height="58" rx="10" fill="#ccfbf1" stroke="#0f766e" stroke-width="3"/>
                <rect x="176" y="122" width="18" height="10" rx="2" fill="#0d9488"/>
            </g>
            <g class="anim-stop-kilau" fill="#10b981">
                <path d="M226 140 L230 128 L234 140 L246 144 L234 148 L230 160 L226 148 L214 144 Z"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Bilas Botol, Bebas Semut &amp; Bau!</text>
        </svg>
    </div>

    {{-- ================= ADEGAN 3: SAMPAH DAPUR JADI BERKAH ================= --}}
    <div x-show="indeks === 3" x-cloak class="relative flex h-full w-full items-center justify-center p-4">
        {{-- Fase 0: Komposter Ember Tumpuk --}}
        <svg x-show="fase === 0" viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            <g class="anim-stop-jatuh">
                <circle cx="168" cy="56" r="9" fill="#34d399" stroke="#064e3b" stroke-width="2"/>
                <ellipse cx="196" cy="52" rx="10" ry="6" fill="#6ee7b7" stroke="#064e3b" stroke-width="2"/>
            </g>
            {{-- Ember tumpuk 2 tingkat --}}
            <rect x="134" y="88" width="92" height="48" rx="8" fill="#10b981" stroke="#064e3b" stroke-width="3"/>
            <rect x="134" y="138" width="92" height="48" rx="8" fill="#047857" stroke="#064e3b" stroke-width="3"/>
            <text x="180" y="116" text-anchor="middle" fill="#fff" font-size="11" font-weight="800">SISA DAPUR</text>
            <text x="180" y="166" text-anchor="middle" fill="#d1fae5" font-size="11" font-weight="800">KOMPOS</text>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Komposter Ember Tumpuk</text>
        </svg>

        {{-- Fase 1: Eco-Enzyme & Tanaman Tumbuh Subur --}}
        <svg x-show="fase === 1" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            {{-- Botol Eco-Enzyme --}}
            <g class="anim-stop-goyang">
                <rect x="78" y="106" width="54" height="76" rx="12" fill="#a7f3d0" stroke="#065f46" stroke-width="3"/>
                <rect x="94" y="92" width="22" height="14" rx="3" fill="#059669"/>
                <text x="105" y="150" text-anchor="middle" fill="#064e3b" font-size="10" font-weight="800">ECO</text>
                <text x="105" y="162" text-anchor="middle" fill="#064e3b" font-size="9" font-weight="700">ENZYME</text>
            </g>
            {{-- Tanaman pot tumbuh subur --}}
            <g class="anim-stop-tumbuh">
                <path d="M206 184 L214 146 L266 146 L274 184 Z" fill="#047857" stroke="#064e3b" stroke-width="3"/>
                <path d="M240 146 V92" stroke="#065f46" stroke-width="4" stroke-linecap="round"/>
                <path d="M240 128 C210 124, 206 104, 220 100 C232 96, 238 112, 240 128 Z" fill="#34d399" stroke="#064e3b" stroke-width="2.5"/>
                <path d="M240 116 C272 112, 276 92, 260 88 C248 84, 242 100, 240 116 Z" fill="#10b981" stroke="#064e3b" stroke-width="2.5"/>
                <circle cx="240" cy="84" r="9" fill="#059669" stroke="#064e3b" stroke-width="2.5"/>
            </g>
            <g class="anim-stop-kilau" fill="#10b981">
                <path d="M174 88 L178 76 L182 88 L194 92 L182 96 L178 108 L174 96 L162 92 Z"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Menyuburkan Tanaman di Rumah!</text>
        </svg>

        {{-- Fase 2: Pisahkan untuk Pengolah Organik RW 04 --}}
        <svg x-show="fase >= 2" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            <g class="anim-stop-goyang">
                <rect x="134" y="96" width="92" height="88" rx="12" fill="#059669" stroke="#064e3b" stroke-width="3"/>
                <rect x="126" y="84" width="108" height="14" rx="6" fill="#047857" stroke="#064e3b" stroke-width="2.5"/>
                <circle cx="180" cy="142" r="22" fill="#ffffff"/>
                <path d="M170 142 L177 149 L192 134" stroke="#059669" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Pisahkan → Siap Diolah di RW 04!</text>
        </svg>
    </div>

    {{-- ================= ADEGAN 4: TABUNG KE BANK SAMPAH ================= --}}
    <div x-show="indeks === 4" x-cloak class="relative flex h-full w-full items-center justify-center p-4">
        {{-- Fase 0: Tumpukan botol, kardus, kaleng bersih --}}
        <svg x-show="fase === 0" viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            <g class="anim-stop-goyang">
                <rect x="74" y="128" width="84" height="54" rx="6" fill="#0d9488" stroke="#134e4a" stroke-width="3"/>
                <text x="116" y="160" text-anchor="middle" fill="#fff" font-size="11" font-weight="800">KARDUS</text>
            </g>
            <g class="anim-stop-goyang" style="animation-delay: 0.35s">
                <rect x="178" y="114" width="38" height="68" rx="9" fill="#99f6e4" stroke="#0f766e" stroke-width="3"/>
                <rect x="189" y="104" width="16" height="10" rx="2" fill="#0f766e"/>
                <rect x="228" y="124" width="38" height="58" rx="6" fill="#a7f3d0" stroke="#065f46" stroke-width="3"/>
            </g>
            <g class="anim-stop-kilau" fill="#0d9488">
                <path d="M180 68 L184 56 L188 68 L200 72 L188 76 L184 88 L180 76 L168 72 Z"/>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Kumpulkan Anorganik Bersih &amp; Kering</text>
        </svg>

        {{-- Fase 1: Timbang di Bank Sampah --}}
        <svg x-show="fase === 1" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            <rect x="108" y="146" width="144" height="40" rx="10" fill="#065f46" stroke="#022c22" stroke-width="3"/>
            <rect x="148" y="156" width="64" height="20" rx="5" fill="#ecfdf5"/>
            <text x="180" y="171" text-anchor="middle" fill="#065f46" font-size="12" font-weight="800">3,5 KG</text>
            <g class="anim-stop-goyang">
                <rect x="128" y="92" width="104" height="50" rx="8" fill="#14b8a6" stroke="#115e59" stroke-width="3"/>
                <text x="180" y="122" text-anchor="middle" fill="#ffffff" font-size="12" font-weight="800">BANK SAMPAH</text>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Setor &amp; Timbang di Bank Sampah RW 04</text>
        </svg>

        {{-- Fase 2: Jadi Buku Tabungan & Koin Hijau --}}
        <svg x-show="fase >= 2" x-cloak viewBox="0 0 360 240" class="h-full max-h-80 w-full max-w-md anim-muncul" fill="none">
            <g class="anim-stop-goyang">
                <rect x="108" y="94" width="144" height="90" rx="12" fill="#059669" stroke="#064e3b" stroke-width="3"/>
                <rect x="122" y="112" width="116" height="16" rx="4" fill="#d1fae5"/>
                <text x="180" y="152" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="800">BUKU TABUNGAN</text>
                <text x="180" y="168" text-anchor="middle" fill="#a7f3d0" font-size="10" font-weight="700">Bank Sampah RW 04</text>
            </g>
            {{-- Koin tabungan naik berkilau --}}
            <g class="anim-stop-kilau">
                <circle cx="94" cy="78" r="14" fill="#34d399" stroke="#064e3b" stroke-width="2.5"/>
                <text x="94" y="83" text-anchor="middle" fill="#064e3b" font-size="12" font-weight="800">Rp</text>
            </g>
            <g class="anim-stop-kilau" style="animation-delay: 0.4s">
                <circle cx="268" cy="78" r="14" fill="#34d399" stroke="#064e3b" stroke-width="2.5"/>
                <text x="268" y="83" text-anchor="middle" fill="#064e3b" font-size="12" font-weight="800">Rp</text>
            </g>
            <text x="180" y="216" text-anchor="middle" fill="#065f46" font-size="13" font-weight="800">Lingkungan Rapi, Keluarga Dapat Tabungan!</text>
        </svg>
    </div>
</div>
