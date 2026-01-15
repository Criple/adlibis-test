<?php

namespace App\Services\DTO;

final readonly class ResponseDTO
{
    public function __construct(
        public bool $success = false,
        public array $data = []
    )
    {}
}
