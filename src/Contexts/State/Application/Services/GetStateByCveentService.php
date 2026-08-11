<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Contexts\State\Domain\Entities\State;
use Src\Shared\Domain\Exceptions\NotFoundException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

final class GetStateByCveentService
{
    public function __construct(private readonly GetStateByCveentUseCase $getStateByCveentUseCase) {}

    public function execute(string $cveEnt): ?State
    {
        $state = $this->getStateByCveentUseCase->execute($cveEnt);
        if ($state === null) {
            throw new NotFoundException("State with cve_ent {$cveEnt} not found.");
        }
        return $state;
    }
}
