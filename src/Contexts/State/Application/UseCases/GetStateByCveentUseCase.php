<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\GetStateByCveentService;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByCveentUseCase
{
    public function __construct(private readonly GetStateByCveentService $service) {}

    public function execute(string $cveEnt): ?State
    {
        return $this->service->execute($cveEnt);
    }
}
