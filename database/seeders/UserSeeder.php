<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем администратора
        User::create([
            'role_id' => 2,
            'surname' => 'Админов',
            'name' => 'Админ',
            'middlename' => 'Админович',
            'email' => 'admin@example.com',
            'phone' => '+7 (999) 111-22-33',
            'login' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'role_id' => 1,
            'surname' => 'Петров',
            'name' => 'Петр',
            'middlename' => 'Петрович',
            'email' => 'user@example.com',
            'phone' => '+7 (999) 444-55-66',
            'login' => 'user',
            'password' => Hash::make('password'),
        ]);
    }
}