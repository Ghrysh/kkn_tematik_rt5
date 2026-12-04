@php $edit = $keluarga->exists; @endphp
<x-layout :judul="$edit ? 'Ubah KK' : 'Tambah KK'" lebar="max-w-lg" navigasi="admin">
    <div class="space-y-5">
        <h1 class="text-2xl font-semibold text-zinc-900 text-balance">
            {{ $edit ? 'Ubah data '.$keluarga->nama_kk : 'Tambah kepala keluarga' }}
        </h1>

        <form method="POST" action="{{ $edit ? route('admin.keluarga.update', $keluarga) : route('admin.keluarga.store') }}" class="kartu p-5 space-y-4">
            @csrf
            @if($edit) @method('PUT') @endif

            <div>
                <label for="rumah_id" class="label">Rumah</label>
                <select id="rumah_id" name="rumah_id" required class="input">
                    <option value="">Pilih rumah</option>
                    @foreach($daftarRumah as $r)
                        <option value="{{ $r->id }}" @selected((int) old('rumah_id', $keluarga->rumah_id) === $r->id)>
                            No. {{ $r->nomor_rumah }} — {{ $r->alamat }}
                        </option>
                    @endforeach
                </select>
                @if($daftarRumah->isEmpty())
                    <p class="mt-1 text-sm text-zinc-600"><a href="{{ route('admin.rumah.create') }}" class="tautan">Buat data rumah dulu</a> sebelum menambah KK.</p>
                @endif
            </div>

            <div>
                <label for="nama_kk" class="label">Nama kepala keluarga</label>
                <input id="nama_kk" name="nama_kk" type="text" required
                       value="{{ old('nama_kk', $keluarga->nama_kk) }}" class="input">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="jumlah_anggota" class="label">Jumlah anggota keluarga</label>
                    <input id="jumlah_anggota" name="jumlah_anggota" type="number" min="1" max="30" required
                           value="{{ old('jumlah_anggota', $keluarga->jumlah_anggota) }}" class="input tabular-nums">
                </div>

                <div>
                    <label for="no_hp" class="label">Nomor WhatsApp (opsional)</label>
                    <input id="no_hp" name="no_hp" type="tel"
                           value="{{ old('no_hp', $keluarga->no_hp) }}"
                           placeholder="08..." class="input tabular-nums">
                </div>
            </div>

            <div>
                <label for="catatan" class="label">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" class="input py-2.5">{{ old('catatan', $keluarga->catatan) }}</textarea>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2">
                <a href="{{ $edit ? route('admin.keluarga.show', $keluarga) : route('admin.rumah.index') }}" class="btn-kedua">Batal</a>
                <button type="submit" class="btn-utama">Simpan</button>
            </div>
        </form>
    </div>
</x-layout>
