<?php

use Mockery;
use Src\Contexts\State\Application\Services\GetStateByCveentService;
use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;
use Src\Shared\Domain\Exceptions\BaseException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Src\Shared\Domain\Exceptions\NotFoundException;

it('returns the state when the repository finds it', function () {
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
    $repository->shouldReceive('getStateByCveent')->once()->with('01')->andReturn($state);

    $useCase = new GetStateByCveentUseCase($repository);
    $service = new GetStateByCveentService($useCase);

    $result = $service->execute('01');

    expect($result)->toBe($state);
});

it('throws a not found exception when the repository does not return the state', function () {
    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('getStateByCveent')->once()->with('99')->andReturnNull();

    $useCase = new GetStateByCveentUseCase($repository);
    $service = new GetStateByCveentService($useCase);

    $service->execute('99');
})->throws(NotFoundException::class, 'State with cve_ent 99 not found.');

it('uses the not found http code for missing states', function () {
    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('getStateByCveent')->once()->with('98')->andReturnNull();

    $useCase = new GetStateByCveentUseCase($repository);
    $service = new GetStateByCveentService($useCase);

    try {
        $service->execute('98');
    } catch (NotFoundException $exception) {
        expect($exception->getCode())->toBe(HttpResponse::HTTP_NOT_FOUND);

        return;
    }

    throw new RuntimeException('Expected a NotFoundException to be thrown.');
});
