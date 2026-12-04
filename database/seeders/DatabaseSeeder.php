<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Membuat akun mahasiswa pertama dari .env bila belum ada. Aman dijalankan berulang. */
    public function run(): void
    {
        $username = env('ADMIN_USERNAME', 'admin');

        if (! User::where('username', $username)->exists()) {
            User::create([
                'name' => env('ADMIN_NAME', 'Mahasiswa KKN'),
                'username' => $username,
                'password' => env('ADMIN_PASSWORD', 'ganti-password-ini'),
            ]);
        }
    }
}
