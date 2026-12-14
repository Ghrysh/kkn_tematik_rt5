@php $edit = $rumah->exists; @endphp
<x-layout :judul="$edit ? 'Ubah Rumah' : 'Tambah Rumah'" lebar="max-w-lg" navigasi="admin">
    <div class="space-y-5">
        <h1 class="text-2xl font-semibold text-zinc-900 text-balance">
            {{ $edit ? 'Ubah Rumah '.$rumah->label_rt.' No. '.$rumah->nomor_rumah : 'Tambah rumah baru' }}
        </h1>

        <form method="POST" action="{{ $edit ? route('admin.rumah.update', $rumah) : route('admin.rumah.store') }}" class="kartu p-5 space-y-4">
            @csrf
            @if($edit) @method('PUT') @endif

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="rt" class="label">RT (RW {{ config('pilah.wilayah.rw') }})</label>
                    <select id="rt" name="rt" required class="input">
                        @foreach($daftarRt as $itemRt)
                            <option value="{{ $itemRt }}" @selected(old('rt', $rumah->rt ?? '05') === $itemRt)>RT {{ $itemRt }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nomor_rumah" class="label">Nomor rumah</label>
                    <input id="nomor_rumah" name="nomor_rumah" type="text" required
                           value="{{ old('nomor_rumah', $rumah->nomor_rumah) }}"
                           placeholder="Contoh: 12 atau 12A" class="input">
                </div>
            </div>

            <div>
                <label for="alamat" class="label">Alamat lengkap</label>
                <input id="alamat" name="alamat" type="text" required
                       value="{{ old('alamat', $rumah->alamat) }}"
                       class="input">
            </div>

            <div>
                <label for="catatan" class="label">Catatan lokasi (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" class="input py-2.5" placeholder="Contoh: depan warung, gang 2">{{ old('catatan', $rumah->catatan) }}</textarea>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2">
                <a href="{{ route('admin.rumah.index') }}" class="btn-kedua">Batal</a>
                <button type="submit" class="btn-utama">Simpan</button>
            </div>
        </form>

        @if($edit)
            <div class="flex justify-end">
                <x-konfirmasi :aksi="route('admin.rumah.destroy', $rumah)"
                              label="Hapus rumah"
                              judul="Hapus Rumah {{ $rumah->label_rt }} No. {{ $rumah->nomor_rumah }}?"
                              pesan="Semua data KK dan kuesioner di rumah ini ikut terhapus." />
            </div>
        @endif
    </div>
</x-layout>
