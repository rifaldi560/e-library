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
            'name' => 'John Doe',
            'email' => 'john@elibrary.com',
            'password' => bcrypt('user123'),
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@elibrary.com',
            'password' => bcrypt('user123'),
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'Bob Johnson',
            'email' => 'bob@elibrary.com',
            'password' => bcrypt('user123'),
            'is_admin' => false,
        ]);
    }
}
