<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

final class UpdateStateUseCase
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(int $id, array $data): ?State
    {
        return $this->stateRepository->updateState($id, $data);
    }
}
