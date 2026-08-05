<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\GetMunicipalitiesFromInegiService;
use Src\Shared\Application\DTOs\Cities;

final class GetMunicipalitiesFromInegiUseCase
{
    public function __construct(private readonly GetMunicipalitiesFromInegiService $service) {}

    public function execute(string $cveEnt): Cities
    {
        return $this->service->execute($cveEnt);
    }
}
