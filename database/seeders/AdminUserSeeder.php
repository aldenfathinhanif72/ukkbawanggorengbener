<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Bawang Goreng',
            'email' => 'admin@bawanggoreng.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'joined_at' => now(),
        ]);
    }
}