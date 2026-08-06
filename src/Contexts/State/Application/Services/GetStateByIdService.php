<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\GetStateByIdUseCase;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByIdService
{
    public function __construct(private readonly GetStateByIdUseCase $useCase) {}

    public function execute(int $id): ?State
    {
        return $this->useCase->execute($id);
    }
}
