<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\DeleteStateUseCase;

final class DeleteStateService
{
    public function __construct(private readonly DeleteStateUseCase $useCase) {}

    public function execute(int $id): bool
    {
        return $this->useCase->execute($id);
    }
}
