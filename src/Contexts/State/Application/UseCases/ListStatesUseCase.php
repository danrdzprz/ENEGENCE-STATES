<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\ListStatesService;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

final class ListStatesUseCase
{
    public function __construct(private readonly ListStatesService $service) {}

    public function execute(PaginationOptions $options): Pagination
    {
        return $this->service->execute($options);
    }
}
