<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rumah', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_rumah', 20);
            $table->string('alamat');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('keluarga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rumah_id')->constrained('rumah')->cascadeOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama_kk');
            $table->unsignedTinyInteger('jumlah_anggota')->default(1);
            $table->string('no_hp', 20)->nullable();
            $table->text('pin');
            $table->string('login_token', 64)->unique();
            $table->text('catatan')->nullable();
            $table->timestamp('terakhir_masuk')->nullable();
            $table->timestamps();
        });

        Schema::create('kuesioner', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->cascadeOnDelete();
            $table->enum('jenis', ['pre', 'post']);
            $table->string('nama_responden');
            $table->unsignedTinyInteger('usia')->nullable();
            $table->string('pendidikan', 20)->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->json('jawaban');
            $table->text('jawaban_fasilitas')->nullable();
            $table->text('jawaban_harapan')->nullable();
            $table->enum('diisi_oleh', ['warga', 'mahasiswa'])->default('warga');
            $table->timestamps();
            $table->unique(['keluarga_id', 'jenis']);
        });

        Schema::create('laporan_pilah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status_pilah', ['ya', 'sebagian', 'tidak']);
            $table->decimal('organik_kg', 6, 2)->default(0);
            $table->decimal('anorganik_kg', 6, 2)->default(0);
            $table->decimal('residu_kg', 6, 2)->default(0);
            $table->enum('cara_ukur', ['timbang', 'perkiraan'])->default('perkiraan');
            $table->string('foto')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('dicatat_oleh', ['warga', 'mahasiswa'])->default('warga');
            $table->boolean('sudah_input_lldikti')->default(false);
            $table->timestamps();
            $table->unique(['keluarga_id', 'tanggal']);
        });

        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis', ['pendataan', 'edukasi', 'monitoring']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('materi_dibaca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keluarga_id')->constrained('keluarga')->cascadeOnDelete();
            $table->string('materi', 50);
            $table->timestamps();
            $table->unique(['keluarga_id', 'materi']);
        });

        Schema::create('pengaturan', function (Blueprint $table) {
            $table->string('kunci', 50)->primary();
            $table->text('nilai')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('materi_dibaca');
        Schema::dropIfExists('kunjungan');
        Schema::dropIfExists('laporan_pilah');
        Schema::dropIfExists('kuesioner');
        Schema::dropIfExists('keluarga');
        Schema::dropIfExists('rumah');
    }
};
