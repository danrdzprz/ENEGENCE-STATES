<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByCveentUseCase
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(string $cveEnt): ?State
    {
        return $this->stateRepository->getStateByCveent($cveEnt);
    }
}
