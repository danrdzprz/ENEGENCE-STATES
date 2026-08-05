<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\UpdateStateService;
use Src\Contexts\State\Domain\Entities\State;

final class UpdateStateUseCase
{
    public function __construct(private readonly UpdateStateService $service) {}

    public function execute(int $id, array $data): ?State
    {
        return $this->service->execute($id, $data);
    }
}
