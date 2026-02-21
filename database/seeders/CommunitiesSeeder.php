<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommunitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('communities')->insert([
            [
                'name' => 'ชุมชนพระนคร',
                'lat' => '13.7563',
                'long' => '100.5018',
                'district' => 'พระนคร',
                'province' => 'กรุงเทพมหานคร',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ชุมชนเมืองเชียงใหม่',
                'lat' => '18.7883',
                'long' => '98.9853',
                'district' => 'เมืองเชียงใหม่',
                'province' => 'เชียงใหม่',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ชุมชนเมืองภูเก็ต',
                'lat' => '7.9519',
                'long' => '98.3381',
                'district' => 'เมืองภูเก็ต',
                'province' => 'ภูเก็ต',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ชุมชนเมืองขอนแก่น',
                'lat' => '16.4397',
                'long' => '102.8330',
                'district' => 'เมืองขอนแก่น',
                'province' => 'ขอนแก่น',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ชุมชนเมืองอุบลราชธานี',
                'lat' => '15.2294',
                'long' => '104.8571',
                'district' => 'เมืองอุบลราชธานี',
                'province' => 'อุบลราชธานี',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}