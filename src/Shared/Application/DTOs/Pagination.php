<?php

namespace Src\Shared\Application\DTOs;

// 'draw' => $dto->draw,
// 'recordsTotal' => $recordsTotal,
// 'recordsFiltered' => $recordsFiltered,
// 'data' => $data,

final class Pagination
{
    private function __construct(
        public readonly int $draw,
        public readonly int $recordsTotal,
        public readonly int $recordsFiltered,
        public readonly array $data
    ) {}

    public static function create(array $data): static {
        return new self(
            draw: $data['draw'],
            recordsTotal: $data['recordsTotal'],
            recordsFiltered: $data['recordsFiltered'],
            data: $data['data']
        );
    }
}