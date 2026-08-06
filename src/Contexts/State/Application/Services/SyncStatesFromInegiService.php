<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\SyncStatesFromInegiUseCase;

final class SyncStatesFromInegiService
{
    public function __construct(private readonly SyncStatesFromInegiUseCase $useCase) {}

    public function execute(): int
    {
        return $this->useCase->execute();
    }
}
