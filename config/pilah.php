<?php

/*
 | Isi kuesioner diambil apa adanya dari
 | "Kuesioner Pre-test KKNT 2026_Nyengseret RW04.pdf".
 | Bagian G (kendala) dibaca terbalik: skor tinggi = kendala besar.
 */

return [

    'wilayah' => [
        'rt' => env('PILAH_RT', '01-09'),
        'rw' => env('PILAH_RW', '04'),
        'kelurahan' => env('PILAH_KELURAHAN', 'Nyengseret'),
        'kecamatan' => env('PILAH_KECAMATAN', 'Astanaanyar'),
        'kota' => env('PILAH_KOTA', 'Kota Bandung'),
    ],

    'daftar_rt' => ['01', '02', '03', '04', '05', '06', '07', '08', '09'],

    'skala' => [
        1 => 'Sangat tidak setuju',
        2 => 'Tidak setuju',
        3 => 'Netral',
        4 => 'Setuju',
        5 => 'Sangat setuju',
    ],

    'pendidikan' => ['SD', 'SMP', 'SMA', 'Diploma', 'S1'],

    'bagian' => [
        'A' => [
            'judul' => 'Pengetahuan tentang penanganan sampah',
            'soal' => [
                1 => 'Saya mengetahui perbedaan antara sampah organik dan anorganik.',
                2 => 'Saya mengetahui jenis sampah rumah tangga yang dapat didaur ulang atau dimanfaatkan kembali.',
                3 => 'Saya memahami dampak membuang sampah sembarangan terhadap lingkungan dan kesehatan.',
                4 => 'Saya memahami prinsip 3R (Reduce, Reuse, Recycle/Mengurangi, Menggunakan, dan Daur Ulang) dalam pengelolaan sampah.',
            ],
        ],
        'B' => [
            'judul' => 'Sikap dan kesadaran lingkungan',
            'soal' => [
                5 => 'Menjaga kebersihan lingkungan merupakan tanggung jawab setiap anggota keluarga.',
                6 => 'Saya merasa bertanggung jawab terhadap sampah yang dihasilkan rumah tangga saya.',
                7 => 'Pemilahan sampah rumah tangga penting untuk mengurangi pencemaran lingkungan.',
                8 => 'Saya bersedia mengajak anggota keluarga untuk memilah sampah.',
            ],
        ],
        'C' => [
            'judul' => 'Perubahan perilaku pemilahan sampah',
            'soal' => [
                9 => 'Saya memisahkan sampah organik dan anorganik sebelum dibuang.',
                10 => 'Saya menyediakan tempat sampah yang berbeda untuk sampah organik dan anorganik.',
                11 => 'Saya membiasakan anggota keluarga memilah sampah dari sumbernya.',
                12 => 'Saya membuang sampah sesuai dengan jenis dan tempat penampungannya.',
            ],
        ],
        'D' => [
            'judul' => 'Perilaku pengurangan dan pemanfaatan sampah',
            'soal' => [
                13 => 'Saya mengurangi penggunaan kantong plastik sekali pakai.',
                14 => 'Saya menggunakan kembali barang yang masih layak digunakan.',
                15 => 'Saya mengolah sampah organik menjadi kompos atau bentuk pemanfaatan lainnya.',
                16 => 'Saya mengumpulkan sampah anorganik yang memiliki nilai ekonomi untuk didaur ulang atau disalurkan ke bank sampah.',
            ],
        ],
        'E' => [
            'judul' => 'Partisipasi masyarakat',
            'soal' => [
                17 => 'Saya mengikuti kegiatan sosialisasi atau edukasi pengelolaan sampah.',
                18 => 'Saya berpartisipasi dalam kegiatan kebersihan lingkungan.',
                19 => 'Saya bersedia terlibat dalam kegiatan bank sampah atau pengolahan sampah organik.',
            ],
        ],
        'F' => [
            'judul' => 'Keberlanjutan perubahan perilaku',
            'soal' => [
                20 => 'Saya akan terus memilah sampah meskipun tidak ada kegiatan sosialisasi.',
                21 => 'Saya akan mempertahankan kebiasaan mengurangi sampah plastik.',
                22 => 'Saya bersedia mengikuti program pengelolaan sampah secara berkelanjutan.',
                23 => 'Saya bersedia menerapkan pengelolaan sampah secara konsisten dalam kehidupan sehari-hari.',
            ],
        ],
        'G' => [
            'judul' => 'Kendala dalam pengelolaan sampah',
            'terbalik' => true,
            'soal' => [
                24 => 'Saya mengalami kesulitan dalam memilah sampah organik dan anorganik di rumah.',
                25 => 'Keterbatasan tempat atau fasilitas menjadi kendala bagi saya dalam memilah sampah.',
                26 => 'Saya masih kesulitan mengetahui cara mengolah sampah menjadi sesuatu yang bermanfaat.',
                27 => 'Kurangnya informasi dan sosialisasi menjadi salah satu kendala dalam menerapkan pengelolaan sampah yang baik.',
            ],
        ],
        'H' => [
            'judul' => 'Harapan dan kebutuhan masyarakat',
            'soal' => [
                28 => 'Saya berharap terdapat sosialisasi atau edukasi secara rutin mengenai pemilahan dan pengelolaan sampah.',
                29 => 'Saya berharap tersedia fasilitas tempat sampah terpilah yang memadai di lingkungan tempat tinggal.',
                30 => 'Saya berharap terdapat program pengolahan sampah yang mudah diterapkan dan memberikan manfaat bagi masyarakat.',
                31 => 'Saya berharap adanya pendampingan dan keterlibatan masyarakat secara berkelanjutan dalam program pengelolaan sampah.',
            ],
        ],
    ],

    'terbuka' => [
        'jawaban_fasilitas' => 'Menurut Bapak/Ibu, fasilitas atau bantuan apa yang dibutuhkan untuk mendukung pengelolaan sampah di lingkungan tempat tinggal?',
        'jawaban_harapan' => 'Apa harapan Bapak/Ibu terhadap program KKN Tematik dalam membantu mengatasi permasalahan sampah di lingkungan ini?',
    ],

    // Bagian yang dihitung sebagai skor pemahaman & perilaku (1-5).
    'bagian_skor' => ['A', 'B', 'C', 'D', 'E', 'F'],

    // Ambang "sudah paham" dari rata-rata bagian A (pengetahuan) dan C (perilaku pilah).
    'ambang_paham' => 4.0,

    /*
     | Perkiraan berat bila warga tidak punya timbangan.
     | Sumber: tabel acuan alternatif timbangan di
     | "Modul Tata Laksana Kegiatan Socio-Engineering.pdf" (nilai tengah rentang).
     | kering = anorganik/residu, normal = organik.
     */
    'wadah' => [
        'kresek_kecil' => ['nama' => 'Kresek kecil (4,5 liter)', 'kering' => 0.85, 'normal' => 1.45],
        'kresek_sedang' => ['nama' => 'Kresek sedang / ember 10 liter', 'kering' => 1.75, 'normal' => 3.0],
        'kresek_besar' => ['nama' => 'Kresek besar / ember 20 liter', 'kering' => 3.5, 'normal' => 6.0],
        'kresek_jumbo' => ['nama' => 'Kresek jumbo / ember 30 liter', 'kering' => 5.25, 'normal' => 9.0],
    ],

    'isi_wadah' => [
        '1' => 'Penuh',
        '0.5' => 'Setengah',
        '0.25' => 'Seperempat',
    ],

    'status_pilah' => [
        'ya' => 'Ya, sudah dipilah',
        'sebagian' => 'Sebagian dipilah',
        'tidak' => 'Belum dipilah',
    ],

    'jenis_kunjungan' => [
        'pendataan' => 'Pendataan',
        'edukasi' => 'Edukasi',
        'monitoring' => 'Monitoring',
    ],

    // Urutan materi belajar warga. Isi ada di resources/views/warga/materi/{slug}.blade.php
    'materi' => [
        'jenis-sampah' => 'Kenali 4 Jenis Sampah',
        'cara-memilah' => 'Cara Mudah Memilah di Rumah',
        'olah-organik' => 'Ubah Sampah Dapur Jadi Berkah',
        'bank-sampah' => 'Anorganik Bernilai & Bank Sampah',
        'b3-residu' => 'Waspada B3 & Kelola Residu',
    ],

    // Daftar soal permainan interaktif "Tantangan Pilah Sampah"
    'permainan' => [
        [
            'nama' => 'Sisa Nasi & Sayur',
            'kategori' => 'organik',
            'ikon' => 'nasi',
            'penjelasan' => 'Sisa makanan dan sayur cepat membusuk dan bisa diolah jadi kompos atau pakan maggot.',
        ],
        [
            'nama' => 'Botol Air Mineral',
            'kategori' => 'anorganik',
            'ikon' => 'botol',
            'penjelasan' => 'Botol plastik PET bernilai ekonomis. Kosongkan, bilas, pipihkan, lalu setor ke bank sampah!',
        ],
        [
            'nama' => 'Baterai Bekas Jam',
            'kategori' => 'b3',
            'ikon' => 'baterai',
            'penjelasan' => 'Baterai mengandung logam berat beracun (B3). Pisahkan di wadah tertutup, jangan dicampur sampah biasa.',
        ],
        [
            'nama' => 'Popok Bayi Bekas',
            'kategori' => 'residu',
            'ikon' => 'popok',
            'penjelasan' => 'Popok sekali pakai sulit didaur ulang, sehingga masuk ke tempat sampah Residu.',
        ],
        [
            'nama' => 'Kulit Pisang & Buah',
            'kategori' => 'organik',
            'ikon' => 'buah',
            'penjelasan' => 'Kulit buah kaya nutrisi alami, cocok untuk eco-enzyme, biopori, atau komposter dapur.',
        ],
        [
            'nama' => 'Kardus Bekas Paket',
            'kategori' => 'anorganik',
            'ikon' => 'kardus',
            'penjelasan' => 'Kardus kering termasuk anorganik yang mudah didaur ulang dan laku di bank sampah.',
        ],
        [
            'nama' => 'Lampu Neon Rusak',
            'kategori' => 'b3',
            'ikon' => 'lampu',
            'penjelasan' => 'Lampu neon mengandung merkuri berbahaya (B3). Bungkus kardus agar tidak pecah dan pisahkan.',
        ],
        [
            'nama' => 'Tisu Kotor & Masker',
            'kategori' => 'residu',
            'ikon' => 'tisu',
            'penjelasan' => 'Tisu kotor dan masker bekas tidak bisa didaur ulang, masukkan ke kantong Residu.',
        ],
        [
            'nama' => 'Kaleng Susu / Minuman',
            'kategori' => 'anorganik',
            'ikon' => 'kaleng',
            'penjelasan' => 'Kaleng aluminium atau logam sangat bernilai untuk didaur ulang. Bilas dulu agar tidak bau.',
        ],
        [
            'nama' => 'Daun Kering Halaman',
            'kategori' => 'organik',
            'ikon' => 'daun',
            'penjelasan' => 'Daun kering adalah bahan karbon terbaik untuk campuran kompos agar tidak berbau.',
        ],
    ],

    // Laporan dianggap aktif bila ada dalam N hari terakhir.
    'hari_aktif' => 7,
];
