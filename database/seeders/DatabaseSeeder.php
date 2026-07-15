<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@umah.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@umah.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Mahasiswa Demo',
            'email' => 'user@umah.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        Setting::set('website_name', 'Lost and Found UMAH Palembang');
        Setting::set('ai_threshold', '85');
        Setting::set('contact_email', 'lostfound@umah.ac.id');
        Setting::set('address', 'Universitas Muhammadiyah Ahmad Dahlan Palembang');
        Setting::set('phone', '+62 711 000000');
    }
}
