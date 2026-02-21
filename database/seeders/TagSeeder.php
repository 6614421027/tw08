<?php


namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    DB::table('tag')->insert([
        ['tag_name' => 'ชุมชน'],
        ['tag_name' => 'ท่องเที่ยว'],
        ['tag_name' => 'วัฒนธรรม'],
    ]);
}
}
