<?php

use Mockery;
use Src\Contexts\State\Application\Services\UpdateStateService;
use Src\Contexts\State\Application\UseCases\UpdateStateUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

it('delegates state updates to the use case', function () {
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
    $repository->shouldReceive('updateState')->once()->with(1, ['nomgeo' => 'Nuevo nombre'])->andReturn($state);

    $useCase = new UpdateStateUseCase($repository);
    $service = new UpdateStateService($useCase);

    $result = $service->execute(1, ['nomgeo' => 'Nuevo nombre']);

    expect($result)->toBe($state);
});
