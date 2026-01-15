<?php

namespace Database\Seeders;

use App\Models\VideoPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VideoPostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            VideoPost::create([
                'title' => 'Post title ' . $i,
                'description' => 'Post description ' . $i,
                'url' => 'http://post_url_' . $i . '.com',
            ]);
        }
    }
}
