<?php

use Mockery;
use Src\Contexts\State\Application\Services\GetMunicipalitiesFromInegiService;
use Src\Contexts\State\Application\UseCases\GetMunicipalitiesFromInegiUseCase;
use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;
use Src\Shared\Application\DTOs\Cities;
use Src\Shared\Application\DTOs\CityMetadatos;
use Src\Shared\Domain\Contracts\INEGIServiceContract;
use Src\Shared\Domain\Exceptions\BaseException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

it('returns municipalities when the state exists', function () {
    $state = State::create([
        'cvegeo' => '01',
        'cve_ent' => '01',
        'nomgeo' => 'Aguascalientes',
        'nom_abrev' => 'AGS',
        'pob_total' => 1250000,
        'pob_femenina' => 650000,
        'pob_masculina' => 600000,
    ]);

    $cities = new Cities(
        datos: [],
        metadatos: new CityMetadatos('INEGI'),
        numReg: 0,
    );

    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('getStateByCveent')->once()->with('01')->andReturn($state);

    $inegiService = Mockery::mock(INEGIServiceContract::class);
    $inegiService->shouldReceive('getMunicipalities')->once()->with('01')->andReturn($cities);

    $getStateByCveentUseCase = new GetStateByCveentUseCase($repository);
    $getMunicipalitiesUseCase = new GetMunicipalitiesFromInegiUseCase($inegiService);

    $service = new GetMunicipalitiesFromInegiService($getStateByCveentUseCase, $getMunicipalitiesUseCase);

    $result = $service->execute('01');

    expect($result)->toBe($cities);
});

it('throws a not found exception when the state does not exist', function () {
    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('getStateByCveent')->once()->with('99')->andReturnNull();

    $getStateByCveentUseCase = new GetStateByCveentUseCase($repository);
    $getMunicipalitiesUseCase = new GetMunicipalitiesFromInegiUseCase(Mockery::mock(INEGIServiceContract::class));

    $service = new GetMunicipalitiesFromInegiService($getStateByCveentUseCase, $getMunicipalitiesUseCase);

    $service->execute('99');
})->throws(BaseException::class, 'State with cve_ent 99 not found.');

it('uses the not found http status code for missing states', function () {
    $repository = Mockery::mock(StateRepositoryContract::class);
    $repository->shouldReceive('getStateByCveent')->once()->with('98')->andReturnNull();

    $getStateByCveentUseCase = new GetStateByCveentUseCase($repository);
    $getMunicipalitiesUseCase = new GetMunicipalitiesFromInegiUseCase(Mockery::mock(INEGIServiceContract::class));

    $service = new GetMunicipalitiesFromInegiService($getStateByCveentUseCase, $getMunicipalitiesUseCase);

    try {
        $service->execute('98');
    } catch (BaseException $exception) {
        expect($exception->getCode())->toBe(HttpResponse::HTTP_NOT_FOUND);

        return;
    }

    throw new RuntimeException('Expected a BaseException to be thrown.');
});
