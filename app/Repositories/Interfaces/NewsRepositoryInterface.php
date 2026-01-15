<?php

namespace App\Repositories\Interfaces;

use App\Models\News;
use App\Services\News\DTO\CreateNewsDTO;
use Illuminate\Database\Eloquent\Collection;

interface NewsRepositoryInterface
{
    public function getNews(): Collection;

    public function createNews(CreateNewsDTO $createNewsDTO): bool;

    public function showNews(int $newsId): News;
}
