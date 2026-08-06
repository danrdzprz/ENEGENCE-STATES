<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\GetMunicipalitiesFromInegiUseCase;
use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Shared\Application\DTOs\Cities;
use Src\Shared\Domain\Exceptions\BaseException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

final class GetMunicipalitiesFromInegiService
{
    public function __construct(
        private readonly GetStateByCveentUseCase $getStateByCveentUseCase,
        private readonly GetMunicipalitiesFromInegiUseCase $getMunicipalitiesFromInegiUseCase,
    ) {}

    public function execute(string $cveEnt): Cities
    {
        $state = $this->getStateByCveentUseCase->execute($cveEnt);
        if ($state === null) {
            throw new BaseException("State with cve_ent {$cveEnt} not found.", HttpResponse::HTTP_NOT_FOUND);
        }

        return $this->getMunicipalitiesFromInegiUseCase->execute($cveEnt);
    }
}
