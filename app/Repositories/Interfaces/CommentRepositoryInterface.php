<?php

namespace App\Repositories\Interfaces;

use App\Models\Comment;
use App\Services\Comments\DTO\CreateCommentDTO;
use App\Services\Comments\DTO\UpdateCommentDTO;

interface CommentRepositoryInterface
{
    public function createComment(CreateCommentDTO $createCommentDTO): bool;

    public function showComment(int $commentId): Comment;

    public function updateComment(UpdateCommentDTO $updateCommentDTO): bool;

    public function deleteComment(int $commentId): bool;
}
