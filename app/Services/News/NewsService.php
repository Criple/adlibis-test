<?php

namespace App\Services\News;

use App\Models\News;
use App\Repositories\Interfaces\NewsRepositoryInterface;
use App\Services\News\DTO\CreateNewsDTO;
use App\Services\News\Interfaces\NewsServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class NewsService implements NewsServiceInterface
{

    public function __construct(
        private NewsRepositoryInterface $newsRepository,
    )
    {
    }

    public function getNews(): Collection
    {
        return $this->newsRepository->getNews();
    }

    public function createNews(CreateNewsDTO $createNewsDTO): bool
    {
        return $this->newsRepository->createNews($createNewsDTO);
    }

    public function showNews(int $newsId): News
    {
        return $this->newsRepository->showNews($newsId);
    }
}
