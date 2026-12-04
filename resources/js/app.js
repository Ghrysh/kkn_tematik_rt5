import Alpine from 'alpinejs';
import { Html5Qrcode } from 'html5-qrcode';

window.Alpine = Alpine;

// Perkiraan berat dari wadah. Nilai dikirim dari config/pilah.php lewat atribut data.
Alpine.data('lapor', (awal) => ({
    cara: awal.cara ?? 'perkiraan',
    wadah: awal.wadah,
    isi: { organik: '1', anorganik: '1', residu: '1' },
    jenisWadah: { organik: 'kosong', anorganik: 'kosong', residu: 'kosong' },
    jumlah: { organik: 1, anorganik: 1, residu: 1 },
    kg: awal.kg,

    perkiraan(jenis) {
        const w = this.wadah[this.jenisWadah[jenis]];
        if (!w) return 0;
        const per = jenis === 'organik' ? w.normal : w.kering;
        return Math.round(per * parseFloat(this.isi[jenis]) * Math.max(1, this.jumlah[jenis] || 1) * 100) / 100;
    },

    berat(jenis) {
        return this.cara === 'timbang' ? parseFloat(this.kg[jenis] || 0) : this.perkiraan(jenis);
    },

    total() {
        return Math.round((this.berat('organik') + this.berat('anorganik') + this.berat('residu')) * 100) / 100;
    },

    tampil(n) {
        return n.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    },
}));

// Kuesioner per bagian, dengan cek jawaban sebelum lanjut.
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
        this.pesan = '';
        this.langkah++;
        this.$nextTick(() => this.$refs.atas.scrollIntoView());
    },

    kembali() {
        this.pesan = '';
        this.langkah--;
        this.$nextTick(() => this.$refs.atas.scrollIntoView());
    },
}));

// Pemindai QR Code kartu warga.
Alpine.data('qrScanner', () => ({
    aktif: false,
    galat: '',
    scanner: null,

    async buka() {
        this.galat = '';
        this.$refs.dialogQr.showModal();
        this.scanner ??= new Html5Qrcode('qr-reader');

        try {
            await this.scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (teks) => this.tanganiHasil(teks),
                () => {},
            );
            this.aktif = true;
        } catch {
            this.aktif = false;
            this.galat = 'Kamera tidak dapat dibuka. Izinkan akses kamera atau pilih foto QR di bawah.';
        }
    },

    async tutup() {
        if (this.scanner && this.aktif) {
            try {
                await this.scanner.stop();
            } catch {}
        }
        this.aktif = false;
        if (this.$refs.dialogQr.open) {
            this.$refs.dialogQr.close();
        }
    },

    async scanFoto(event) {
        const file = event.target.files?.[0];
        if (!file) return;
        this.galat = '';

        if (this.scanner && this.aktif) {
            try {
                await this.scanner.stop();
            } catch {}
            this.aktif = false;
        }

        this.scanner ??= new Html5Qrcode('qr-reader');
        try {
            const teks = await this.scanner.scanFile(file, false);
            this.tanganiHasil(teks);
        } catch {
            this.galat = 'QR Code tidak terbaca pada foto ini. Coba foto lebih jelas.';
        } finally {
            event.target.value = '';
        }
    },

    async tanganiHasil(teks) {
        const match = String(teks).match(/\/m\/([A-Za-z0-9]+)/);
        if (!match) {
            this.galat = 'QR Code bukan kartu Pilah Sampah RT 05.';
            return;
        }
        await this.tutup();
        window.location.href = '/m/' + match[1];
    },
}));

Alpine.start();
