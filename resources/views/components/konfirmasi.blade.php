@props([
    'aksi',
    'label' => 'Hapus',
    'judul' => 'Hapus data ini?',
    'pesan' => 'Data yang dihapus tidak bisa dikembalikan.',
    'kelas' => 'btn-bahaya btn-kecil',
    'method' => 'DELETE',
])

<div x-data class="inline-block">
    <button type="button" @click="$refs.dialog.showModal()" class="{{ $kelas }}">
        {{ $label }}
    </button>

    <dialog x-ref="dialog" aria-labelledby="dlg-{{ md5($aksi.$label) }}" class="m-auto w-full max-w-sm rounded-xl border border-zinc-200 bg-white p-5 text-left shadow-lg">
        <h2 id="dlg-{{ md5($aksi.$label) }}" class="text-base font-semibold text-zinc-900">{{ $judul }}</h2>
        <p class="mt-2 text-sm text-zinc-600 text-pretty">{{ $pesan }}</p>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button" @click="$refs.dialog.close()" class="btn-kedua btn-kecil">
                Batal
            </button>
            <form method="POST" action="{{ $aksi }}">
                @csrf
                @if($method !== 'POST')
                    @method($method)
                @endif
                <button type="submit" class="btn-bahaya btn-kecil">
                    {{ $label }}
                </button>
            </form>
        </div>
    </dialog>
</div>
