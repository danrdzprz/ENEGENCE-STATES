<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByIdService
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(int $id): ?State
    {
        return $this->stateRepository->getStateById($id);
    }
}
