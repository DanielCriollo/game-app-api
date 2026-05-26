<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name'       => 'Admin User',
                'username'   => 'admin',
                'email'      => 'admin@example.com',
                'password'   => Hash::make('1234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Manager User',
                'username'   => 'manager',
                'email'      => 'manager@example.com',
                'password'   => Hash::make('1234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Test User',
                'username'   => 'testuser',
                'email'      => 'test@example.com',
                'password'   => Hash::make('1234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
