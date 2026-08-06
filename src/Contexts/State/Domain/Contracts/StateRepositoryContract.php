<?php

namespace Src\Contexts\State\Domain\Contracts;

use Src\Contexts\State\Domain\Entities\State;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

interface StateRepositoryContract
{
    public function list(PaginationOptions $options): Pagination;

    public function getStateById(int $id): ?State;

    public function getStateByCveent(string $cveEnt): ?State;

    public function createState(array $data): State;

    public function sync(array $data): array;

    public function updateState(int $id, array $data): ?State;

    public function deleteState(int $id): bool;
}
