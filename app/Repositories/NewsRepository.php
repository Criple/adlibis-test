<?php

namespace App\Repositories;

use App\Models\News;
use App\Repositories\Interfaces\NewsRepositoryInterface;
use App\Services\News\DTO\CreateNewsDTO;
use Illuminate\Database\Eloquent\Collection;

class NewsRepository implements NewsRepositoryInterface
{
    public function getNews(): Collection
    {
        return News::all();
    }

    public function createNews(CreateNewsDTO $createNewsDTO): bool
    {
        if (News::create([
            'title' => $createNewsDTO->title,
            'description' => $createNewsDTO->description,
        ])) {
            return true;
        }

        return false;
    }

    public function showNews(int $newsId): News
    {
        $news = News::findOrFail($newsId);
        $news->comments = $news->comments()
            ->orderBy('id')
            ->cursorPaginate(15);

        return $news;
    }
}
