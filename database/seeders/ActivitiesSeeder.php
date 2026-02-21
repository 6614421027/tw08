<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('activities')->insert([
        ['name' => 'งานประเพณีลอยกระทง', 'date' => '2025-11-15'],
        ['name' => 'ตลาดชุมชน', 'date' => '2025-12-01'],
    ]); //
    }
}
