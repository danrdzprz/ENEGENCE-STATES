<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\CreateStateService;
use Src\Contexts\State\Domain\Entities\State;

final class CreateStateUseCase
{
    public function __construct(private readonly CreateStateService $service) {}

    public function execute(array $data): State
    {
        return $this->service->execute($data);
    }
}
