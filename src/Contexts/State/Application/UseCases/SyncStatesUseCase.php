<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Entities\State;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;

final class SyncStatesUseCase
{
    public function __construct(private readonly StateRepositoryContract $repository) {}

    public function execute(array $data): array
    {
        return $this->repository->sync($data);
    }
}
