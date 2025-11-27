<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@elibrary.com',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@elibrary.com',
            'password' => bcrypt('super123'),
            'is_admin' => true,
        ]);
    }
}
