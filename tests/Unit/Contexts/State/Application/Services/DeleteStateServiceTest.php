<?php

use Mockery;
use Src\Contexts\State\Application\Services\DeleteStateService;
use Src\Contexts\State\Application\UseCases\DeleteStateUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;

it('delegates state deletion to the use case', function () {
    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('deleteState')->once()->with(7)->andReturn(true);

    $useCase = new DeleteStateUseCase($repository);
    $service = new DeleteStateService($useCase);

    $result = $service->execute(7);

    expect($result)->toBeTrue();
});
