@props([
    'teks',
    'id' => 'suara',
    'label' => 'Dengarkan',
    'terang' => false,
    'audio' => null,
])

<button
    type="button"
    x-data="{
        idBtn: @js($id),
        teksBtn: @js($teks),
        audioBtn: @js($audio),
        get aktif() { return $store.audio.sedangBicara && $store.audio.idAktif === this.idBtn; }
    }"
    @click="$store.audio.toggleBicara(teksBtn, idBtn, audioBtn)"
    :aria-pressed="aktif"
    {{ $attributes->merge([
        'class' => $terang
            ? 'inline-flex min-h-9 items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-semibold text-white ring-1 ring-white/25 backdrop-blur-xs transition hover:bg-white/25 active:scale-95'
            : 'inline-flex min-h-9 items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100 active:scale-95'
    ]) }}
>
    <span x-show="!aktif" class="inline-flex items-center gap-1.5">
        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8.5a5 5 0 010 7M18.5 6a8.5 8.5 0 010 12" />
        </svg>
        <span>{{ $label }}</span>
    </span>
    <span x-show="aktif" x-cloak class="inline-flex items-center gap-1.5">
        <span class="flex h-3.5 items-end gap-0.5" aria-hidden="true">
            <span class="bar-suara-1 h-full w-1 rounded-full bg-current"></span>
            <span class="bar-suara-2 h-full w-1 rounded-full bg-current"></span>
            <span class="bar-suara-3 h-full w-1 rounded-full bg-current"></span>
        </span>
        <span>Berhenti</span>
    </span>
</button>
