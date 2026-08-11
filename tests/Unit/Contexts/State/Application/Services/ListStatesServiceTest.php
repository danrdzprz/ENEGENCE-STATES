<?php

use Mockery;
use Src\Contexts\State\Application\Services\ListStatesService;
use Src\Contexts\State\Application\UseCases\ListStatesUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Shared\Application\DTOs\Pagination;
use Src\Shared\Application\DTOs\PaginationOptions;

it('returns paginated states from the repository', function () {
    $options = PaginationOptions::create((object) [
        'draw' => 1,
        'start' => 0,
        'length' => 10,
        'search' => [],
        'order' => [],
        'columns' => [],
    ]);

    $pagination = Pagination::create([
        'draw' => 1,
        'recordsTotal' => 1,
        'recordsFiltered' => 1,
        'data' => [['cve_ent' => '01']],
    ]);

    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('list')->once()->with($options)->andReturn($pagination);

    $useCase = new ListStatesUseCase($repository);
    $service = new ListStatesService($useCase);

    $result = $service->execute($options);

    expect($result)->toBe($pagination);
});
