<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@rajsecurity.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'), // Change this!
            ]
        );
    }
}
