<x-layout judul="Laporan Harian Warga" lebar="max-w-6xl" navigasi="admin">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold text-zinc-900 text-balance">Laporan harian sampah</h1>
            <a href="{{ route('admin.ekspor', 'laporan') }}" class="btn-kedua btn-kecil">Unduh CSV LLDIKTI</a>
        </div>

        <form method="GET" action="{{ route('admin.laporan') }}" class="kartu p-4 grid grid-cols-1 gap-3 sm:flex sm:flex-wrap sm:items-end">
            <div>
                <label for="dari" class="label text-sm">Dari tanggal</label>
                <input id="dari" name="dari" type="date" value="{{ $dari->format('Y-m-d') }}" class="input text-sm tabular-nums">
            </div>
            <div>
                <label for="sampai" class="label text-sm">Sampai tanggal</label>
                <input id="sampai" name="sampai" type="date" value="{{ $sampai->format('Y-m-d') }}" class="input text-sm tabular-nums">
            </div>
            <div>
                <label for="lldikti" class="label text-sm">Status LLDIKTI</label>
                <select id="lldikti" name="lldikti" class="input text-sm">
                    <option value="">Semua</option>
                    <option value="belum" @selected($lldikti === 'belum')>Belum diinput</option>
                    <option value="sudah" @selected($lldikti === 'sudah')>Sudah diinput</option>
                </select>
            </div>
            <button type="submit" class="btn-utama btn-kecil">Tampilkan</button>
        </form>

        @if($laporan->isEmpty())
            <div class="kartu p-8 text-center text-zinc-600">
                Tidak ada laporan pada rentang tanggal ini.
            </div>
        @else
            {{-- Tampilan kartu untuk HP --}}
            <div class="space-y-3 md:hidden">
                @foreach($laporan as $l)
                    <article class="kartu p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.keluarga.show', $l->keluarga) }}" class="font-semibold text-zinc-900 hover:underline block truncate">
                                    {{ $l->keluarga->kode }} · {{ $l->keluarga->nama_kk }}
                                </a>
                                <p class="text-xs text-zinc-600 tabular-nums">{{ $l->tanggal->translatedFormat('D, j M Y') }} · {{ ucfirst($l->status_pilah) }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.laporan.lldikti', $l) }}" class="shrink-0">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-kecil rounded-lg border px-2.5 text-xs font-medium {{ $l->sudah_input_lldikti ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-zinc-300 bg-white text-zinc-700' }}">
                                    {{ $l->sudah_input_lldikti ? 'Sudah LLDIKTI' : 'Tandai LLDIKTI' }}
                                </button>
                            </form>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs tabular-nums">
                            <div class="rounded-lg bg-emerald-50/70 p-2">
                                <p class="text-zinc-600">Organik</p>
                                <p class="font-semibold text-zinc-900">{{ $l->organik_kg }} kg</p>
                            </div>
                            <div class="rounded-lg bg-teal-50/70 p-2">
                                <p class="text-zinc-600">Anorganik</p>
                                <p class="font-semibold text-zinc-900">{{ $l->anorganik_kg }} kg</p>
                            </div>
                            <div class="rounded-lg bg-zinc-100 p-2">
                                <p class="text-zinc-600">Residu</p>
                                <p class="font-semibold text-zinc-900">{{ $l->residu_kg }} kg</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <div>
                                @if($l->foto)
                                    <a href="{{ asset('storage/'.$l->foto) }}" target="_blank" rel="noopener" class="tautan">Lihat foto</a>
                                @endif
                            </div>
                            <x-konfirmasi :aksi="route('admin.laporan.destroy', $l)"
                                          label="Hapus"
                                          judul="Hapus laporan tanggal {{ $l->tanggal->format('d/m/Y') }}?"
                                          pesan="Laporan dari {{ $l->keluarga->nama_kk }} akan dihapus permanen."
                                          kelas="text-xs font-medium text-red-700 hover:underline" />
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Tampilan tabel untuk layar lebar --}}
            <div class="hidden md:block kartu overflow-x-auto">
                <table class="w-full text-left text-sm tabular-nums">
                    <thead class="border-b border-zinc-200 bg-zinc-50 text-zinc-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">KK & Alamat</th>
                            <th class="px-4 py-3 font-medium">Pilah</th>
                            <th class="px-4 py-3 font-medium text-right">Organik</th>
                            <th class="px-4 py-3 font-medium text-right">Anorganik</th>
                            <th class="px-4 py-3 font-medium text-right">Residu</th>
                            <th class="px-4 py-3 font-medium text-right">LLDIKTI</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @foreach($laporan as $l)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-zinc-900">{{ $l->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.keluarga.show', $l->keluarga) }}" class="font-medium text-zinc-900 hover:underline">
                                        {{ $l->keluarga->kode }} · {{ $l->keluarga->nama_kk }} ({{ $l->keluarga->jumlah_anggota }})
                                    </a>
                                    <p class="text-xs text-zinc-600">{{ $l->keluarga->alamat }}</p>
                                    @if($l->foto)
                                        <a href="{{ asset('storage/'.$l->foto) }}" target="_blank" rel="noopener" class="text-xs tautan">Lihat foto</a>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-zinc-800">{{ ucfirst($l->status_pilah) }}</td>
                                <td class="px-4 py-3 text-right">{{ $l->organik_kg }}</td>
                                <td class="px-4 py-3 text-right">{{ $l->anorganik_kg }}</td>
                                <td class="px-4 py-3 text-right">{{ $l->residu_kg }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.laporan.lldikti', $l) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-kecil rounded-lg border px-2.5 text-xs font-medium {{ $l->sudah_input_lldikti ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-zinc-300 bg-white text-zinc-700 hover:bg-zinc-50' }}">
                                            {{ $l->sudah_input_lldikti ? 'Sudah' : 'Tandai sudah' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <x-konfirmasi :aksi="route('admin.laporan.destroy', $l)"
                                                  label="Hapus"
                                                  judul="Hapus laporan tanggal {{ $l->tanggal->format('d/m/Y') }}?"
                                                  pesan="Laporan dari {{ $l->keluarga->nama_kk }} akan dihapus permanen."
                                                  kelas="text-xs font-medium text-red-700 hover:underline" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $laporan->links() }}
        @endif
    </div>
</x-layout>
