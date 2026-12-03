<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('statuses')->insert([
            ['name' => 'На модерации', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Активно', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Отклонено', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Архив', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}