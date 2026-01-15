<?php

namespace App\Repositories;

use App\Models\VideoPost;
use App\Repositories\Interfaces\PostRepositoryInteface;
use App\Services\Posts\DTO\CreatePostDTO;
use Illuminate\Database\Eloquent\Collection;

class PostRepository implements PostRepositoryInteface
{

    public function getPosts(): Collection
    {
        return VideoPost::all();
    }

    public function createPost(CreatePostDTO $createPostDTO): bool
    {
        if (VideoPost::create([
            'title' => $createPostDTO->title,
            'description' => $createPostDTO->description,
            'url' => $createPostDTO->url,
        ])) {
            return true;
        }

        return false;
    }

    public function showPost(int $postId): VideoPost
    {
        $post = VideoPost::findOrFail($postId);
        $post->comments = $post->comments()
            ->orderBy('id')
            ->cursorPaginate(15);

        return $post;
    }

}
