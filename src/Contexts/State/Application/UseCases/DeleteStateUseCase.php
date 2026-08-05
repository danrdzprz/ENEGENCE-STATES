<?php

namespace Src\Contexts\State\Application\UseCases;

use Src\Contexts\State\Application\Services\DeleteStateService;

final class DeleteStateUseCase
{
    public function __construct(private readonly DeleteStateService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->execute($id);
    }
}
