<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat User Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@lms.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Buat User Peserta
        User::create([
            'name' => 'Peserta Satu',
            'email' => 'peserta1@lms.test',
            'password' => Hash::make('password'),
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Peserta Dua',
            'email' => 'peserta2@lms.test',
            'password' => Hash::make('password'),
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Peserta Tiga',
            'email' => 'peserta3@lms.test',
            'password' => Hash::make('password'),
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);

        $this->command->info('User seeder berhasil dijalankan!');
        $this->command->info('Admin: admin@lms.test / password');
        $this->command->info('Peserta: peserta1@lms.test / password');
    }
}
