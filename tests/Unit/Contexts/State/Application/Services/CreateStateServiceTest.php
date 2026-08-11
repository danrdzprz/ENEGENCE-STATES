<?php

use Mockery;
use Src\Contexts\State\Application\Services\CreateStateService;
use Src\Contexts\State\Application\UseCases\CreateStateUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

it('delegates state creation to the use case', function () {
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
    $repository->shouldReceive('createState')
        ->once()
        ->with([
            'cvegeo' => '01',
            'cve_ent' => '01',
            'nomgeo' => 'Aguascalientes',
            'nom_abrev' => 'AGS',
            'pob_total' => 1250000,
            'pob_femenina' => 650000,
            'pob_masculina' => 600000,
        ])
        ->andReturn($state);

    $useCase = new CreateStateUseCase($repository);
    $service = new CreateStateService($useCase);

    $result = $service->execute([
        'cvegeo' => '01',
        'cve_ent' => '01',
        'nomgeo' => 'Aguascalientes',
        'nom_abrev' => 'AGS',
        'pob_total' => 1250000,
        'pob_femenina' => 650000,
        'pob_masculina' => 600000,
    ]);

    expect($result)->toBe($state);
});
