<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Транспорт', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Недвижимость', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Электроника', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Работа', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Услуги', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Личные вещи', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Животные', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}