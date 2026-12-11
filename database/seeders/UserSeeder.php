<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bloome.test'],
            [
                'name' => 'Admin Bloomé',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@bloome.test'],
            [
                'name' => 'Pengunjung Bloomé',
                'password' => 'password',
                'role' => 'user',
            ]
        );
    }
}
