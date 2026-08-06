<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByIdUseCase
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(int $id): ?State
    {
        return $this->stateRepository->getStateById($id);
    }
}
