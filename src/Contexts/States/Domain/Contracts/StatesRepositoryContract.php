<?php

namespace Src\Contexts\States\Domain\Contracts;

use Src\Contexts\States\Domain\Models\States;

use App\Shared\Application\DTOs\PaginationOptions;
use App\Shared\Application\DTOs\Pagination; 

interface StatesRepositoryContract
{
    public function getAllStates(PaginationOptions $options): Pagination;

    public function getStateById(int $id): States | null;

    public function getStateByCveent(string $cvegeo): States | null;

    public function createState(array $data): States;

    public function updateState(int $id, array $data): States | null;

    public function deleteState(int $id): bool;
}