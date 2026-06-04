<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // Untuk mengenkripsi password

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin SITARIS',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123') // Enkripsi password
        ]);
    }
}