<?php

namespace Src\Shared\Domain\Contracts;

use Src\Shared\Application\DTOs\Cities;
use Src\Shared\Application\DTOs\States;

interface INEGIServiceContract
{
    public function getStates(): States;

    public function getMunicipalities(string $cveEnt): Cities;
}
