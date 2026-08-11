<?php

use Mockery;
use Src\Contexts\State\Application\Services\SyncStatesFromInegiService;
use Src\Contexts\State\Application\UseCases\SyncStatesFromInegiUseCase;
use Src\Contexts\State\Application\UseCases\SyncStatesUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Shared\Application\DTOs\AllStates;
use Src\Shared\Application\DTOs\Metadatos;
use Src\Shared\Application\DTOs\States;
use Src\Shared\Domain\Contracts\INEGIServiceContract;

it('returns the number of synced states', function () {
    $states = new States(
        datos: [new AllStates('01', '01', 'Aguascalientes', 'AGS', 1250000, 650000, 600000, 1000)],
        metadatos: new Metadatos('INEGI'),
        numReg: 1,
    );

    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('sync')->once()->with(
        Mockery::on(fn (array $rows): bool => count($rows) === 1 && $rows[0]['cve_ent'] === '01')
    )->andReturn([
        ['cve_ent' => '01'],
    ]);

    $inegiService = Mockery::mock(INEGIServiceContract::class);
    $inegiService->shouldReceive('getStates')->once()->andReturn($states);

    $syncStatesUseCase = new SyncStatesUseCase($repository);
    $useCase = new SyncStatesFromInegiUseCase($inegiService, $syncStatesUseCase);
    $service = new SyncStatesFromInegiService($useCase);

    $result = $service->execute();

    expect($result)->toBe(1);
});
