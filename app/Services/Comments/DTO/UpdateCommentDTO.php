<?php

namespace App\Services\Comments\DTO;

final readonly class UpdateCommentDTO
{
    public function __construct(
        public int $commentId,
        public string $text,
    )
    {}
}
