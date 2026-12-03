<?php

namespace Database\Seeders;

use App\Models\Role; // Добавлен импорт модели
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'Пользователь']);
        Role::create(['name' => 'Администратор']);
    }
}