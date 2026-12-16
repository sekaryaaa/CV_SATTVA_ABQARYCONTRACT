<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat akun admin untuk login uji coba
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@demo.app',
            'password' => Hash::make('password123'),
        ]);

        // 2. Memanggil ProyekSeeder (jika kamu punya file ProyekSeeder)
        // Jika file ProyekSeeder.php kamu masih ada, buka komentar di bawah ini:
        // $this->call(ProyekSeeder::class);
    }
}
