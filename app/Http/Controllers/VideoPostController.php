<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVideoPostRequest;
use App\Http\Resources\ResponseResource;
use App\Models\VideoPost;
use App\Services\DTO\ResponseDTO;
use App\Services\Posts\Interfaces\PostServiceInterface;
use Illuminate\Http\Request;

class VideoPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PostServiceInterface $postService)
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                $postService->getPosts()->toArray(),
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        CreateVideoPostRequest $createVideoPostRequest,
        PostServiceInterface $postService
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                $postService->createPost($createVideoPostRequest->getData()),
                [],
            )
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(
        VideoPost $videoPost,
        PostServiceInterface $postService
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                $postService->showPost($videoPost->id)->toArray(),
            )
        );
    }

}
