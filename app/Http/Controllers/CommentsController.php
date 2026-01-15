<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\ResponseResource;
use App\Models\Comment;
use App\Services\Comments\CommentService;
use App\Services\DTO\ResponseDTO;
use Illuminate\Http\Request;

class CommentsController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        CreateCommentRequest $createCommentRequest,
        CommentService $commentService
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                $commentService->createComment($createCommentRequest->getData()),
                [],
            )
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(
        Comment $comment,
        CommentService $commentService
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                $commentService->showComment($comment->id)->toArray(),
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Comment $comment,
        UpdateCommentRequest $updateCommentRequest,
        CommentService $commentService
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                $commentService->updateComment($updateCommentRequest->getData()),
                [],
            )
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Comment $comment,
        CommentService $commentService
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                $commentService->deleteComment($comment->id),
                [],
            )
        );
    }
}
