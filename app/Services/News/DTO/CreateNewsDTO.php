<?php

namespace App\Services\News\DTO;

final readonly class CreateNewsDTO
{
    public function __construct(
        public string $title,
        public string $description = '',
    )
    {}
}
