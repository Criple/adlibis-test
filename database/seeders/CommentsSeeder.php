<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use App\Models\VideoPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usersIds = User::all()->pluck('id')->toArray();
        $news = News::all();
        $posts = VideoPost::all();

        foreach ($news as $new) {
            for ($i = 0; $i <= 20; $i++) {
                Comment::create([
                    'user_id' => $usersIds[array_rand($usersIds)],
                    'commentable_id' => $new->id,
                    'commentable_type' => News::class,
                    'text' => $new->title . ' comment'
                ]);
            }
        }
        foreach ($posts as $post) {
            for ($i = 0; $i <= 20; $i++) {
                Comment::create([
                    'user_id' => $usersIds[array_rand($usersIds)],
                    'commentable_id' => $post->id,
                    'commentable_type' => VideoPost::class,
                    'text' => $post->title . ' comment'
                ]);
            }
        }
    }
}
