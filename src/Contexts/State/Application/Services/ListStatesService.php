<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

final class ListStatesService
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(PaginationOptions $options): Pagination
    {
        return $this->stateRepository->list($options);
    }
}
