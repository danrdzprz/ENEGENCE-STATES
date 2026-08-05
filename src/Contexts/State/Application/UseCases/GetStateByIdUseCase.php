<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\GetStateByIdService;
use Src\Contexts\State\Domain\Entities\State;

final class GetStateByIdUseCase
{
    public function __construct(private readonly GetStateByIdService $service) {}

    public function execute(int $id): ?State
    {
        return $this->service->execute($id);
    }
}
