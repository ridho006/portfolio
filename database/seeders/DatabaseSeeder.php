<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        ['email' => $email, 'password' => $password] = config('portfolio.admin');

        if (! $email || strlen((string) $password) < 8) {
            throw new RuntimeException('Isi ADMIN_EMAIL dan ADMIN_PASSWORD (min. 8 karakter) di .env');
        }

        User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
        Profile::firstOrCreate([], ['name' => 'Nama Kamu', 'headline' => 'Web Developer', 'bio' => 'Ubah profil ini lewat halaman admin.']);
    }
}
