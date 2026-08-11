<?php

use Mockery;
use Src\Contexts\State\Application\Services\GetStateByIdService;
use Src\Contexts\State\Application\UseCases\GetStateByIdUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

it('returns the state found by id', function () {
    $state = State::create([
        'cvegeo' => '01',
        'cve_ent' => '01',
        'nomgeo' => 'Aguascalientes',
        'nom_abrev' => 'AGS',
        'pob_total' => 1250000,
        'pob_femenina' => 650000,
        'pob_masculina' => 600000,
    ]);

    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('getStateById')->once()->with(3)->andReturn($state);

    $useCase = new GetStateByIdUseCase($repository);
    $service = new GetStateByIdService($useCase);

    $result = $service->execute(3);

    expect($result)->toBe($state);
});
