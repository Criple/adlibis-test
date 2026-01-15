<?php

namespace App\Services\Comments;

use App\Models\Comment;
use App\Repositories\Interfaces\CommentRepositoryInterface;
use App\Services\Comments\DTO\CreateCommentDTO;
use App\Services\Comments\DTO\UpdateCommentDTO;
use App\Services\Comments\Interfaces\CommentServiceInterface;

class CommentService implements CommentServiceInterface
{

    public function __construct(
        public CommentRepositoryInterface $commentRepository
    )
    {}

    public function createComment(CreateCommentDTO $createCommentDTO): bool
    {
        return $this->commentRepository->createComment($createCommentDTO);
    }

    public function showComment(int $commentId): Comment
    {
        return $this->commentRepository->showComment($commentId);
    }

    public function updateComment(UpdateCommentDTO $updateCommentDTO): bool
    {
        return $this->commentRepository->updateComment($updateCommentDTO);
    }

    public function deleteComment(int $commentId): bool
    {
        return $this->commentRepository->deleteComment($commentId);
    }

}
