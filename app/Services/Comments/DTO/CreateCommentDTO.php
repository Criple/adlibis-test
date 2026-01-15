<?php

namespace App\Services\Comments\DTO;

final readonly class CreateCommentDTO
{
    public function __construct(
        public int $userId,
        public int $commentableId,
        public string $commentableType,
        public string $text = '',
    )
    {}
}
