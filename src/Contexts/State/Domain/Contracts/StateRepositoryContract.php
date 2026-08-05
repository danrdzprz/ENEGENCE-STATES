<?php

namespace Src\Contexts\State\Domain\Contracts;

use Src\Contexts\State\Domain\Entities\State;

use App\Shared\Application\DTOs\PaginationOptions;
use App\Shared\Application\DTOs\Pagination; 

interface StateRepositoryContract
{
    public function list(PaginationOptions $options): Pagination;

    public function getStateById(int $id): State | null;

    public function getStateByCveent(string $cvegeo): State | null;

    public function createState(array $data): State;

    public function updateState(int $id, array $data): State | null;

    public function deleteState(int $id): bool;
}