import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Mesin Suara Voice-Over Wanita Indonesia (MP3 Neural id-ID-GadisNeural + Fallback Wanita Indonesia)
let pemutarMp3 = null;

function pilihSuaraWanitaIndonesia() {
    if (!('speechSynthesis' in window)) return null;
    const daftar = window.speechSynthesis.getVoices() || [];
    const daftarId = daftar.filter(
        (v) => (v.lang && v.lang.toLowerCase().startsWith('id')) || (v.name && v.name.toLowerCase().includes('indonesia')),
    );
    if (!daftarId.length) return null;

    const kataWanita = ['gadis', 'damayanti', 'female', 'wanita', 'google bahasa indonesia', 'siti', 'putri'];
    return (
        daftarId.find((v) => kataWanita.some((k) => v.name.toLowerCase().includes(k))) ||
        daftarId[0]
    );
}

Alpine.store('audio', {
    sedangBicara: false,
    idAktif: null,
    dukunganSuara: true,

    init() {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.getVoices();
            window.speechSynthesis.onvoiceschanged = () => window.speechSynthesis.getVoices();
        }
        window.addEventListener('beforeunload', () => this.berhentiBicara());
    },

    // Putar audio MP3 suara wanita Indonesia natural (khusus video/narasi)
    putarMp3(url, id = 'mp3', onSelesai = null, onProgres = null) {
        this.berhentiBicara();
        if (!url) return;

        pemutarMp3 = new Audio(url);
        pemutarMp3.preload = 'auto';

        pemutarMp3.onplay = () => {
            this.sedangBicara = true;
            this.idAktif = id;
        };
        pemutarMp3.ontimeupdate = () => {
            if (onProgres && pemutarMp3 && pemutarMp3.duration > 0) {
                onProgres(Math.min(100, Math.round((pemutarMp3.currentTime / pemutarMp3.duration) * 100)));
            }
        };
        pemutarMp3.onended = () => {
            this.sedangBicara = false;
            this.idAktif = null;
            if (onProgres) onProgres(100);
            if (onSelesai) onSelesai();
        };
        pemutarMp3.onerror = () => {
            this.sedangBicara = false;
            this.idAktif = null;
        };

        pemutarMp3.play().catch(() => {
            this.sedangBicara = false;
            this.idAktif = null;
        });
    },

    bicara(teks, id = null) {
        this.berhentiBicara();
        if (!('speechSynthesis' in window) || !teks) return;

        const ucapan = new SpeechSynthesisUtterance(teks);
        ucapan.lang = 'id-ID';
        ucapan.rate = 0.93;
        ucapan.pitch = 1.08;

        const suaraWanita = pilihSuaraWanitaIndonesia();
        if (suaraWanita) ucapan.voice = suaraWanita;

        ucapan.onstart = () => {
            this.sedangBicara = true;
            this.idAktif = id;
        };
        ucapan.onend = () => {
            this.sedangBicara = false;
            this.idAktif = null;
        };
        ucapan.onerror = () => {
            this.sedangBicara = false;
            this.idAktif = null;
        };

        window.speechSynthesis.speak(ucapan);
    },

    toggleBicara(teks, id = 'utama', urlMp3 = null) {
        if (this.sedangBicara && this.idAktif === id) {
            this.berhentiBicara();
            return;
        }
        if (urlMp3) {
            this.putarMp3(urlMp3, id);
        } else {
            this.bicara(teks, id);
        }
    },

    berhentiBicara() {
        if (pemutarMp3) {
            try {
                pemutarMp3.pause();
                pemutarMp3.currentTime = 0;
            } catch {}
            pemutarMp3 = null;
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        this.sedangBicara = false;
        this.idAktif = null;
    },
});

// Pemutar Video Animasi Stop-Motion Edukasi Interaktif + Fullscreen Portrait
Alpine.data('pemutarEdukasi', (konfig) => ({
    adegan: konfig.adegan || [],
    csrf: konfig.csrf,
    selesaiSlugs: konfig.selesaiSlugs || [],
    indeks: 0,
    sedangPutar: false,
    progres: 0,
    tamat: false,
    layarPenuh: false,

    get aktif() {
        return this.adegan[this.indeks] || null;
    },

    get fase() {
        const daftar = this.aktif?.fase || [];
        if (!daftar.length) return 0;
        let f = 0;
        for (let i = 0; i < daftar.length; i++) {
            if (this.progres >= daftar[i].mulai) f = i;
        }
        return f;
    },

    get subtitleAktif() {
        const daftar = this.aktif?.fase || [];
        if (daftar[this.fase]?.teks) return daftar[this.fase].teks;
        return this.aktif?.ringkas || '';
    },

    toggleLayarPenuh() {
        this.layarPenuh = !this.layarPenuh;

        if (this.layarPenuh) {
            document.documentElement.classList.add('overflow-hidden');
            const el = this.$refs.wadahPemutar;
            if (el?.requestFullscreen) {
                el.requestFullscreen().catch(() => {});
            }
            if (screen.orientation?.lock) {
                screen.orientation.lock('portrait').catch(() => {});
            }
        } else {
            document.documentElement.classList.remove('overflow-hidden');
            if (document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen().catch(() => {});
            }
        }
    },

    tutupLayarPenuh() {
        if (!this.layarPenuh) return;
        this.toggleLayarPenuh();
    },

    togglePutar() {
        if (this.sedangPutar) {
            this.jeda();
        } else {
            if (this.tamat) {
                this.indeks = 0;
                this.tamat = false;
            }
            this.putarAdegan(this.indeks);
        }
    },

    putarAdegan(i) {
        if (i < 0 || i >= this.adegan.length) return;
        this.indeks = i;
        this.progres = 0;
        this.tamat = false;
        this.sedangPutar = true;

        const item = this.adegan[i];
        Alpine.store('audio').putarMp3(
            item.audio,
            'video-adegan-' + i,
            () => {
                this.tandaiSelesai(item);
                if (!this.sedangPutar) return;
                if (this.indeks + 1 < this.adegan.length) {
                    setTimeout(() => {
                        if (this.sedangPutar) this.putarAdegan(this.indeks + 1);
                    }, 450);
                } else {
                    this.sedangPutar = false;
                    this.tamat = true;
                }
            },
            (p) => {
                this.progres = p;
            },
        );
    },

    jeda() {
        this.sedangPutar = false;
        Alpine.store('audio').berhentiBicara();
    },

    pilihAdegan(i) {
        this.putarAdegan(i);
    },

    sebelumnya() {
        if (this.indeks > 0) this.pilihAdegan(this.indeks - 1);
    },

    berikutnya() {
        if (this.indeks + 1 < this.adegan.length) this.pilihAdegan(this.indeks + 1);
    },

    async tandaiSelesai(item) {
        if (!item?.urlSelesai || this.selesaiSlugs.includes(item.slug)) return;
        this.selesaiSlugs.push(item.slug);
        try {
            await fetch(item.urlSelesai, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrf,
                    Accept: 'application/json',
                },
            });
        } catch {}
    },
}));

// Komponen cerita / slide interaktif untuk setiap materi edukasi
Alpine.data('ceritaMateri', (narasiDaftar = [], audioDaftar = []) => ({
    slide: 0,
    total: narasiDaftar.length,
    narasiDaftar,
    audioDaftar,
    terbuka: {},

    get narasiAktif() {
        return this.narasiDaftar[this.slide] || '';
    },

    keSlide(i) {
        if (i < 0 || i >= this.total) return;
        Alpine.store('audio').berhentiBicara();
        this.slide = i;
    },

    lanjut() {
        if (this.slide < this.total - 1) this.keSlide(this.slide + 1);
    },

    kembali() {
        if (this.slide > 0) this.keSlide(this.slide - 1);
    },

    toggleKartu(kunci) {
        this.terbuka[kunci] = !this.terbuka[kunci];
    },

    bacaSlide() {
        const url = this.audioDaftar[this.slide] || null;
        Alpine.store('audio').toggleBicara(this.narasiAktif, 'slide-' + this.slide, url);
    },
}));

// Permainan Interaktif "Tantangan Pilah Sampah" (urutan soal acak tiap bermain)
Alpine.data('permainanPilah', (konfig) => ({
    soalAsli: konfig.soal || [],
    daftarSoal: [...(konfig.soal || [])],
    urlSimpan: konfig.urlSimpan,
    csrf: konfig.csrf,
    skorTerbaik: konfig.skorTerbaik || 0,

    status: 'awal',
    indeks: 0,
    benar: 0,
    umpanBalik: null,
    suasana: 'ramah',
    tersimpan: false,

    get soalAktif() {
        return this.daftarSoal[this.indeks] || null;
    },

    get skorAkhir() {
        if (!this.daftarSoal.length) return 0;
        return Math.round((this.benar / this.daftarSoal.length) * 100);
    },

    acakSoal() {
        const arr = [...this.soalAsli];
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        this.daftarSoal = arr;
    },

    mulai() {
        Alpine.store('audio').berhentiBicara();
        this.acakSoal();
        this.status = 'main';
        this.indeks = 0;
        this.benar = 0;
        this.umpanBalik = null;
        this.suasana = 'pikir';
        this.tersimpan = false;
    },

    pilih(kategori) {
        if (this.umpanBalik || !this.soalAktif) return;
        const tepat = this.soalAktif.kategori === kategori;
        if (tepat) {
            this.benar++;
            this.suasana = 'senang';
        } else {
            this.suasana = 'semangat';
        }

        const label = {
            organik: 'Organik (Hijau)',
            anorganik: 'Anorganik (Daur Ulang)',
            b3: 'B3 (Berbahaya)',
            residu: 'Residu (Sisa Akhir)',
        };

        this.umpanBalik = {
            benar: tepat,
            judul: tepat ? 'Hebat! Jawaban Tepat' : `Hampir tepat! Ini masuk ${label[this.soalAktif.kategori]}`,
            penjelasan: this.soalAktif.penjelasan,
        };
    },

    soalBerikutnya() {
        Alpine.store('audio').berhentiBicara();
        this.umpanBalik = null;

        if (this.indeks + 1 < this.daftarSoal.length) {
            this.indeks++;
            this.suasana = 'pikir';
        } else {
            this.status = 'selesai';
            this.suasana = 'senang';
            this.simpanSkor();
        }
    },

    async simpanSkor() {
        if (this.tersimpan) return;
        try {
            const res = await fetch(this.urlSimpan, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrf,
                    Accept: 'application/json',
                },
                body: JSON.stringify({ skor: this.skorAkhir }),
            });
            if (res.ok) {
                const json = await res.json();
                this.skorTerbaik = json.skor_terbaik ?? Math.max(this.skorTerbaik, this.skorAkhir);
                this.tersimpan = true;
            }
        } catch {}
    },
}));

// Kuesioner per bagian
Alpine.data('kuesioner', (jumlahLangkah) => ({
    langkah: 0,
    jumlahLangkah,
    pesan: '',

    lanjut() {
        const bagian = this.$refs['langkah' + this.langkah];
        const kosong = [...bagian.querySelectorAll('fieldset[data-wajib]')].find(
            (f) => !f.querySelector('input:checked'),
        );
        const teksKosong = [...bagian.querySelectorAll('input[required]')].find((i) => !i.value.trim());

        if (kosong || teksKosong) {
            this.pesan = kosong ? 'Masih ada pernyataan yang belum dijawab.' : 'Nama wajib diisi.';
            (kosong ?? teksKosong).scrollIntoView({ block: 'center' });
            return;
        }
        Alpine.store('audio').berhentiBicara();
        this.pesan = '';
        this.langkah++;
        this.$nextTick(() => this.$refs.atas.scrollIntoView());
    },

    kembali() {
        Alpine.store('audio').berhentiBicara();
        this.pesan = '';
        this.langkah--;
        this.$nextTick(() => this.$refs.atas.scrollIntoView());
    },
}));

Alpine.start();
