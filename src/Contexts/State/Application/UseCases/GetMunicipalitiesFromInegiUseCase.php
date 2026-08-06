<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Shared\Application\DTOs\Cities;
use Src\Shared\Domain\Contracts\INEGIServiceContract;

final class GetMunicipalitiesFromInegiUseCase
{
    public function __construct(private readonly INEGIServiceContract $inegiService) {}

    public function execute(string $cveEnt): Cities
    {
        return $this->inegiService->getMunicipalities($cveEnt);
    }
}
