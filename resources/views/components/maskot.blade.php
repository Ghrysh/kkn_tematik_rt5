@props([
    'ukuran' => 'md', // sm | md | lg
    'suasana' => 'ramah', // ramah | senang | semangat | pikir
])

@php
    $dimensi = match ($ukuran) {
        'sm' => 'size-16',
        'lg' => 'size-28',
        default => 'size-22',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex shrink-0 items-center justify-center {$dimensi}"]) }} aria-hidden="true">
    <svg viewBox="0 0 120 120" fill="none" class="h-full w-full anim-melayang drop-shadow-sm">
        {{-- Bayangan lembut di bawah --}}
        <ellipse cx="60" cy="109" rx="28" ry="6" fill="#064e3b" fill-opacity="0.16" />

        {{-- Tunas daun di kepala --}}
        <path d="M60 28 C58 14, 42 10, 39 19 C37 26, 51 30, 60 28 Z" fill="#6ee7b7" stroke="#065f46" stroke-width="2.5" stroke-linejoin="round" />
        <path d="M60 28 C64 13, 82 11, 83 20 C84 27, 70 31, 60 28 Z" fill="#34d399" stroke="#065f46" stroke-width="2.5" stroke-linejoin="round" />

        {{-- Badan karakter Kang Pilah (bentuk daun bulat ramah) --}}
        <rect x="24" y="28" width="72" height="70" rx="34" fill="#ecfdf5" stroke="#065f46" stroke-width="3" />
        <path d="M26 62 C26 84, 41 96, 60 96 C79 96, 94 84, 94 62 C94 74, 80 86, 60 86 C40 86, 26 74, 26 62 Z" fill="#d1fae5" />

        {{-- Tangan kanan melambai --}}
        <g class="anim-lambaian">
            <path d="M94 64 C106 58, 111 49, 106 43 C102 39, 96 44, 92 53" fill="#a7f3d0" stroke="#065f46" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />
        </g>

        {{-- Tangan kiri memegang simbol daun --}}
        <path d="M26 65 C15 66, 13 76, 20 80 C25 82, 29 77, 29 72" fill="#a7f3d0" stroke="#065f46" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />

        {{-- Pipi merona hijau muda --}}
        <ellipse cx="40" cy="67" rx="5.5" ry="3.2" fill="#6ee7b7" fill-opacity="0.7" />
        <ellipse cx="80" cy="67" rx="5.5" ry="3.2" fill="#6ee7b7" fill-opacity="0.7" />

        {{-- Mata berkedip --}}
        <g class="anim-kedip">
            @if($suasana === 'senang')
                <path d="M41 57 C43 52, 48 52, 50 57" stroke="#064e3b" stroke-width="3.2" stroke-linecap="round" />
                <path d="M70 57 C72 52, 77 52, 79 57" stroke="#064e3b" stroke-width="3.2" stroke-linecap="round" />
            @else
                <circle cx="46" cy="56" r="4.3" fill="#064e3b" />
                <circle cx="47.5" cy="54.5" r="1.4" fill="#ffffff" />
                <circle cx="74" cy="56" r="4.3" fill="#064e3b" />
                <circle cx="75.5" cy="54.5" r="1.4" fill="#ffffff" />
            @endif
        </g>

        {{-- Mulut (terbuka dinamis saat Voice-Over bicara) --}}
        <path
            x-show="!$store.audio.sedangBicara"
            d="{{ $suasana === 'pikir' ? 'M54 71 Q60 69 66 71' : 'M50 68 Q60 77 70 68' }}"
            stroke="#064e3b"
            stroke-width="3"
            stroke-linecap="round"
            fill="none"
        />
        <ellipse
            x-cloak
            x-show="$store.audio.sedangBicara"
            cx="60"
            cy="72"
            rx="7"
            ry="5.5"
            fill="#065f46"
        />
        <path
            x-cloak
            x-show="$store.audio.sedangBicara"
            d="M55 74 Q60 77 65 74"
            stroke="#6ee7b7"
            stroke-width="2"
            stroke-linecap="round"
        />
    </svg>
</div>
