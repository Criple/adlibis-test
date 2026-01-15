<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateNewsRequest;
use App\Http\Resources\ResponseResource;
use App\Models\News;
use App\Services\DTO\ResponseDTO;
use App\Services\News\Interfaces\NewsServiceInterface;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        NewsServiceInterface $newsService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                $newsService->getNews()->toArray(),
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        CreateNewsRequest $createNewsRequest,
        NewsServiceInterface $newsService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                $newsService->createNews($createNewsRequest->getData()),
                [],
            )
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(
        News $news,
        NewsServiceInterface $newsService
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                $newsService->showNews($news->id)->toArray(),
            )
        );
    }

}
