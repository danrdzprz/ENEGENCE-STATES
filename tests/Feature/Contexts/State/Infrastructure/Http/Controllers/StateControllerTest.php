<?php

use Mockery;
use Src\Contexts\State\Application\Services\GetStateByCveentService;
use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Contexts\State\Domain\Contracts\StateRepositoryContract;
use Src\Contexts\State\Domain\Entities\State;

it('renders the state index page', function () {
    $response = $this->get(route('web.states.index'));

    $response->assertStatus(200);
    $response->assertViewIs('pages.states.index');
});

it('renders the state detail page using the injected service', function () {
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

    $this->app->instance(GetStateByCveentService::class, $service);

    $response = $this->get(route('web.states.show', ['id' => '01']));

    $response->assertStatus(200);
    $response->assertViewIs('pages.states.show');
    $response->assertViewHas('state', $state);
});
