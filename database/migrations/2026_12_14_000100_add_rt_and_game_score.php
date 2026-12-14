<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rumah', function (Blueprint $table) {
            if (! Schema::hasColumn('rumah', 'rt')) {
                $table->string('rt', 5)->default('05')->after('id')->index();
            }
        });

        Schema::table('keluarga', function (Blueprint $table) {
            if (! Schema::hasColumn('keluarga', 'skor_game')) {
                $table->unsignedSmallInteger('skor_game')->default(0)->after('terakhir_masuk');
            }
            if (! Schema::hasColumn('keluarga', 'main_game_count')) {
                $table->unsignedSmallInteger('main_game_count')->default(0)->after('skor_game');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rumah', function (Blueprint $table) {
            if (Schema::hasColumn('rumah', 'rt')) {
                $table->dropColumn('rt');
            }
        });

        Schema::table('keluarga', function (Blueprint $table) {
            $cols = array_filter(['skor_game', 'main_game_count'], fn ($c) => Schema::hasColumn('keluarga', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
