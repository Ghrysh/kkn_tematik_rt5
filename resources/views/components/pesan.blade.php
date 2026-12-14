@if(session('berhasil') || session('pesan') || $errors->any())
    <div
        x-data="{ tampil: true }"
        @if(! $errors->any())
            x-init="setTimeout(() => tampil = false, 4500)"
        @endif
        x-show="tampil"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
        class="pointer-events-none fixed inset-x-0 top-4 z-50 mx-auto max-w-md px-4 print:hidden"
        style="top: max(0.85rem, env(safe-area-inset-top));"
    >
        @if(session('berhasil'))
            <div role="status"
                 class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-white/85 bg-white/88 px-4 py-3 text-sm font-semibold text-[#14201b] backdrop-blur-2xl"
                 style="box-shadow: inset 0 1px 0 rgba(255,255,255,0.95), 0 12px 32px rgba(17,56,42,0.14);">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-[#156147] text-white">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <p class="flex-1 leading-snug">{{ session('berhasil') }}</p>
                <button type="button" @click="tampil = false" aria-label="Tutup notifikasi" class="cursor-pointer rounded-lg p-1 text-[#546960] hover:bg-[#156147]/10 hover:text-[#14201b]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @elseif(session('pesan'))
            <div role="status"
                 class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-white/85 bg-white/88 px-4 py-3 text-sm font-medium text-[#14201b] backdrop-blur-2xl"
                 style="box-shadow: inset 0 1px 0 rgba(255,255,255,0.95), 0 12px 32px rgba(17,56,42,0.14);">
                <p class="flex-1 leading-snug">{{ session('pesan') }}</p>
                <button type="button" @click="tampil = false" aria-label="Tutup notifikasi" class="cursor-pointer rounded-lg p-1 text-[#546960] hover:bg-[#156147]/10 hover:text-[#14201b]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div role="alert"
                 class="pointer-events-auto mt-2 flex items-start gap-3 rounded-2xl border border-rose-200/90 bg-white/92 px-4 py-3 text-sm text-rose-900 backdrop-blur-2xl"
                 style="box-shadow: inset 0 1px 0 rgba(255,255,255,0.95), 0 12px 32px rgba(136,19,55,0.12);">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-extrabold text-white">!</span>
                <div class="flex-1">
                    <p class="font-bold">Periksa isian berikut:</p>
                    <ul class="mt-1 list-disc pl-4 text-xs leading-relaxed">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="tampil = false" aria-label="Tutup peringatan" class="cursor-pointer rounded-lg p-1 text-rose-600 hover:bg-rose-50">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif
    </div>
@endif
