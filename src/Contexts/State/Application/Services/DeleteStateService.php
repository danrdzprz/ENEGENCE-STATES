<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;

final class DeleteStateService
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(int $id): bool
    {
        return $this->stateRepository->deleteState($id);
    }
}
