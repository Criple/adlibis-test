<?php

namespace App\Repositories\Interfaces;

use App\Models\VideoPost;
use App\Services\Posts\DTO\CreatePostDTO;
use Illuminate\Database\Eloquent\Collection;

interface PostRepositoryInteface
{
    public function getPosts(): Collection;

    public function createPost(CreatePostDTO $createPostDTO): bool;

    public function showPost(int $postId): VideoPost;
}
