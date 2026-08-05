<?php

namespace Src\Shared\Infrastructure\Persistence;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Src\Shared\Application\DTOs\Cities;
use Src\Shared\Application\DTOs\States;
use Src\Shared\Domain\Contracts\INEGIServiceContract;
use Src\Shared\Domain\Exceptions\GeneralJsonException;

class INEGIService implements INEGIServiceContract
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('inegi.url');
    }

    public function getStates(): States
    {
        $response = Cache::remember('states', 60 * 60 * 24, function () {
            return Http::get("{$this->baseUrl}/mgee/")->json();
        });

        if (! is_array($response)) {
            throw new GeneralJsonException('Invalid response from INEGI API');
        }

        return States::fromArray($response);
    }

    public function getMunicipalities(string $cveEnt): Cities
    {
        $response = Cache::remember("municipalities_{$cveEnt}", 60 * 60 * 24, function () use ($cveEnt) {
            return Http::get("{$this->baseUrl}/mgmm/{$cveEnt}")->json();
        });

        if (! is_array($response)) {
            throw new GeneralJsonException('Invalid response from INEGI API');
        }

        return Cities::fromArray($response);
    }
}
