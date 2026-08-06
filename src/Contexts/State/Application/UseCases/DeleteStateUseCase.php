<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;

final class DeleteStateUseCase
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(int $id): bool
    {
        return $this->stateRepository->deleteState($id);
    }
}
