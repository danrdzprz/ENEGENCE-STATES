<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

final class CreateStateUseCase
{
    public function __construct(private readonly StateRepositoryContract $stateRepository) {}

    public function execute(array $data): State
    {
        return $this->stateRepository->createState($data);
    }
}
