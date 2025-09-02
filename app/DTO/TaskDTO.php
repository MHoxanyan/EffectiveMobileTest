<?php

namespace App\DTO;

readonly class TaskDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description = null,
        public readonly int $status = 0,
    ) {}
}
