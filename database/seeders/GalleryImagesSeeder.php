<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleryImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gallery_images')->insert([
            [
                'gallery_id' => 1,
                'image_path' => 'images/community1.jpg',
                'description' => 'ภาพบรรยากาศชุมชน',
            ],
            [
                'gallery_id' => 2,
                'image_path' => 'images/activity1.jpg',
                'description' => 'ภาพกิจกรรมลอยกระทง',
            ],
        ]);
    }
}