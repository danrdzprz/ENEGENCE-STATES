<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByCveentService
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(string $cveEnt): ?State
    {
        return $this->stateRepository->getStateByCveent($cveEnt);
    }
}
