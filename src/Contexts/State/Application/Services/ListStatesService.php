<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\ListStatesUseCase;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

final class ListStatesService
{
    public function __construct(private readonly ListStatesUseCase $useCase) {}

    public function execute(PaginationOptions $options): Pagination
    {
        return $this->useCase->execute($options);
    }
}
