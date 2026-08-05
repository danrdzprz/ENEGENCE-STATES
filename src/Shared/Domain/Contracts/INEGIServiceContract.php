<?php

namespace Src\Shared\Domain\Contracts;

use Src\Shared\Application\DTOs\States;
use Src\Shared\Application\DTOs\Municipalities;

interface INEGIServiceContract
{
    public function getStates(): States;

    public function getMunicipalities(string $cveEnt): Municipalities;
}