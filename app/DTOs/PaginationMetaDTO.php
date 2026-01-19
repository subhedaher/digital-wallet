<?php

namespace App\DTOs;

use Illuminate\Pagination\CursorPaginator;

class PaginationMetaDTO
{
    public function __construct(
        public int $perPage,
        public ?string $nextCursor,
        public ?string $prevCursor,
    ) {}

    public static function fromCursorPaginator(CursorPaginator $paginator): self
    {
        return new self(
            perPage: $paginator->perPage(),
            nextCursor: $paginator->nextCursor()?->encode(),
            prevCursor: $paginator->previousCursor()?->encode(),
        );
    }

    public function toArray(): array
    {
        return [
            'per_page' => $this->perPage,
            'next_cursor' => $this->nextCursor,
            'prev_cursor' => $this->prevCursor,
        ];
    }
}
