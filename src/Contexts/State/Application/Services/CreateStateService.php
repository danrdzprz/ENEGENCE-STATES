<?php

namespace Src\Contexts\State\Application\Services;

use Src\Contexts\State\Application\UseCases\CreateStateUseCase;
use Src\Contexts\State\Domain\Entities\State;

final class CreateStateService
{
    public function __construct(private readonly CreateStateUseCase $useCase) {}

    public function execute(array $data): State
    {
        return $this->useCase->execute($data);
    }
}
