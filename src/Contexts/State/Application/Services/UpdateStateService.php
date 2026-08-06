<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\UpdateStateUseCase;
use Src\Contexts\State\Domain\Entities\State;

final class UpdateStateService
{
    public function __construct(private readonly UpdateStateUseCase $useCase) {}

    public function execute(int $id, array $data): ?State
    {
        return $this->useCase->execute($id, $data);
    }
}
