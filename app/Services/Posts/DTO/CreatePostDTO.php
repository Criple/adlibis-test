<?php

namespace App\Services\Posts\DTO;

final readonly class CreatePostDTO
{
    public function __construct(
        public string $title,
        public string $description,
        public string $url,
    )
    {}
}
