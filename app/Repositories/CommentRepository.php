<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\Interfaces\CommentRepositoryInterface;
use App\Services\Comments\DTO\CreateCommentDTO;
use App\Services\Comments\DTO\UpdateCommentDTO;

class CommentRepository implements CommentRepositoryInterface
{

    public function createComment(CreateCommentDTO $createCommentDTO): bool
    {
        if (Comment::create([
            'user_id' => $createCommentDTO->userId,
            'commentable_id' => $createCommentDTO->commentableId,
            'commentable_type' => $createCommentDTO->commentableType,
            'text' => $createCommentDTO->text,
        ])) {
            return true;
        }

        return false;
    }

    public function showComment(int $commentId): Comment
    {
        return Comment::findOrFail($commentId);
    }

    public function updateComment(UpdateCommentDTO $updateCommentDTO): bool
    {
        return Comment::findOrFail($updateCommentDTO->commentId)
            ->updateOrFail([
                'text' => $updateCommentDTO->text
            ]);
    }

    public function deleteComment(int $commentId): bool
    {
        return Comment::destroy($commentId);
    }

}
