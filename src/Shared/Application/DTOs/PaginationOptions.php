<?php

namespace Src\Shared\Application\DTOs;

// 'draw' => ['required', 'integer'],
// 'start' => ['required', 'integer', 'min:0'],
// 'length' => ['required', 'integer', 'min:-1'], // -1 handles "All" rows

// // Global Search
// 'search' => ['required', 'array'],
// 'search.value' => ['nullable', 'string'],
// 'search.regex' => ['required', 'string', 'in:true,false'],

// // Column Sorting Array
// 'order' => ['nullable', 'array'],
// 'order.*.column' => ['required', 'integer', 'min:0'],
// 'order.*.dir' => ['required', 'string', 'in:asc,desc'],
// 'order.*.name' => ['nullable', 'string'],

// // Individual Columns Definitions Array
// 'columns' => ['required', 'array'],
// 'columns.*.data' => ['required', 'string'],
// 'columns.*.name' => ['nullable', 'string'],
// 'columns.*.searchable' => ['required', 'string', 'in:true,false'],
// 'columns.*.orderable' => ['required', 'string', 'in:true,false'],
// 'columns.*.search' => ['required', 'array'],
// 'columns.*.search.value' => ['nullable', 'string'],
// 'columns.*.search.regex' => ['required', 'string', 'in:true,false'],
final class PaginationOptions
{
    private function __construct(
        
        public readonly int $draw,// idempotent request identifier, used by DataTables to ensure that the Ajax returns from server-side processing requests are drawn in sequence by DataTables (Ajax requests are asynchronous and thus can return out of sequence). This is used as part of the draw return parameter (see below).
        public readonly int $start,
        public readonly int $length,
        public readonly array $search,   // Format: ['value' => 'search term', 'regex' => false]
        public readonly array $orders,    // Format: [['column' => 'id', 'dir' => 'asc']]
        public readonly array $columns   // Raw configuration mapping lookup
        
    ) {}

    public static function create(Object $data): static {
        return new self(
            draw: $data->draw,
            start: $data->start,
            length: $data->length,
            search: $data->search,
            orders: $data->order ?? [],
            columns: $data->columns ?? [],
        );
    }
    
}