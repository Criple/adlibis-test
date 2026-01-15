<?php

namespace App\Services\Posts;

use App\Models\VideoPost;
use App\Repositories\Interfaces\PostRepositoryInteface;
use App\Services\Posts\DTO\CreatePostDTO;
use App\Services\Posts\Interfaces\PostServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class PostService implements PostServiceInterface
{

    public function __construct(
        public PostRepositoryInteface $postRepository,
    )
    {}

    public function getPosts(): Collection
    {
        return $this->postRepository->getPosts();
    }

    public function createPost(CreatePostDTO $createPostDTO): bool
    {
        return $this->postRepository->createPost($createPostDTO);
    }

    public function showPost(int $postId): VideoPost
    {
        return $this->postRepository->showPost($postId);
    }

}
