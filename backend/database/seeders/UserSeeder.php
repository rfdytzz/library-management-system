<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@library.test',
            'password' => 'admin123',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'john@library.test',
            'password' => 'john123',
            'role' => 'member'
        ]);
    }
}
