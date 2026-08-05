<?php

namespace Src\Contexts\State\Application\Services;

use Src\Shared\Application\DTOs\Cities;
use Src\Shared\Domain\Contracts\INEGIServiceContract;

final class GetMunicipalitiesFromInegiService
{
    public function __construct(private readonly INEGIServiceContract $inegiService) {}

    public function execute(string $cveEnt): Cities
    {
        return $this->inegiService->getMunicipalities($cveEnt);
    }
}
