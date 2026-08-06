<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

final class ListStatesUseCase
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(PaginationOptions $options): Pagination
    {
        return $this->stateRepository->list($options);
    }
}
