<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\SyncStatesFromInegiService;

final class SyncStatesFromInegiUseCase
{
    public function __construct(private readonly SyncStatesFromInegiService $service) {}

    public function execute(): int
    {
        return $this->service->execute();
    }
}
