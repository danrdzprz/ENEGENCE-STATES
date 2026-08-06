<?php

namespace Src\Shared\Application\DTOs;

final class Pagination
{
    private function __construct(
        public readonly int $current_page, 
        public readonly array $data,
        public readonly string $first_page_url, 
        public readonly ?int $from, 
        public readonly int $last_page, 
        public readonly string $last_page_url, 
        public readonly array $links,
        public readonly ?string $next_page_url, 
        public readonly string $path, 
        public readonly int $per_page, 
        public readonly ?string $prev_page_url, 
        public readonly ?int $to, 
        public readonly int $total, 
    ) {}

    public static function create(array $data): static {
        return new self(
            current_page: $data['current_page'],
            data: $data['data'],
            first_page_url: $data['first_page_url'],
            from: $data['from'],
            last_page: $data['last_page'],
            last_page_url: $data['last_page_url'],
            links: $data['links'],
            next_page_url: $data['next_page_url'],
            path: $data['path'],
            per_page: $data['per_page'],
            prev_page_url: $data['prev_page_url'],
            to: $data['to'],
            total: $data['total'],
        );
    }
}