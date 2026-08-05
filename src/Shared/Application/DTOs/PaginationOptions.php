<?php

namespace Src\Shared\Application\DTOs;

final class PaginationOptions
{
    private function __construct(

        public readonly string $page,
        public readonly string $itemsPerPage,
        public readonly null | array $order, 
        public readonly null | string $search, 
        public readonly null | array $filter,
        public readonly null | array $between,
        public readonly null | array $where,
        public readonly null | bool $withTrashed,
        public readonly null | array $searchInColumns,
    ) {}

    public static function create(Object $data): static {
        return new self(
            page: $data->page,
            itemsPerPage: $data->itemsPerPage,
            order: $data->order ?? null,
            search: $data->search ?? null,
            filter: $data->filter ?? null,
            between: $data->between ?? null,
            where: $data->where ?? null,
            withTrashed: $data->withTrashed ?? null,
            searchInColumns: $data->searchInColumns ?? null,
        );
    }
    
}