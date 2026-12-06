<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password di-hash otomatis lewat cast 'hashed' pada model User
        User::updateOrCreate(
            ['email' => 'admin@rentalkamera.test'],
            ['name' => 'Administrator', 'password' => 'admin123']
        );
    }
}
