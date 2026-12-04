<?php

namespace App\Support;

use App\Models\Keluarga;
use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SimpanKuesioner
{
    public static function rules(): array
    {
        $rules = [
            'nama_responden' => ['required', 'string', 'max:255'],
            'usia' => ['nullable', 'integer', 'min:10', 'max:110'],
            'pendidikan' => ['nullable', Rule::in(config('pilah.pendidikan'))],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'jawaban_fasilitas' => ['nullable', 'string', 'max:2000'],
            'jawaban_harapan' => ['nullable', 'string', 'max:2000'],
        ];

        foreach (config('pilah.bagian') as $bagian) {
            foreach (array_keys($bagian['soal']) as $no) {
                $rules["jawaban.$no"] = ['required', 'integer', 'between:1,5'];
            }
        }

        return $rules;
    }

    public static function messages(): array
    {
        return [
            'nama_responden.required' => 'Nama wajib diisi.',
            'jawaban.*.required' => 'Pernyataan nomor :position belum dijawab.',
        ];
    }

    public static function simpan(Request $request, Keluarga $keluarga, string $jenis, string $oleh): Kuesioner
    {
        $data = $request->validate(static::rules(), static::messages());

        $jawaban = [];
        foreach ($data['jawaban'] as $no => $nilai) {
            $jawaban[(int) $no] = (int) $nilai;
        }
        ksort($jawaban);

        return Kuesioner::updateOrCreate(
            ['keluarga_id' => $keluarga->id, 'jenis' => $jenis],
            [
                'nama_responden' => $data['nama_responden'],
                'usia' => $data['usia'] ?? null,
                'pendidikan' => $data['pendidikan'] ?? null,
                'pekerjaan' => $data['pekerjaan'] ?? null,
                'jawaban' => $jawaban,
                'jawaban_fasilitas' => $data['jawaban_fasilitas'] ?? null,
                'jawaban_harapan' => $data['jawaban_harapan'] ?? null,
                'diisi_oleh' => $oleh,
            ],
        );
    }
}
