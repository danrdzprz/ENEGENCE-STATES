<?php

namespace Src\Contexts\State\Infrastructure\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Src\Shared\Infrastructure\Http\Requests\PaginationRequest;

use Src\Contexts\State\Application\UseCases\ListStatesUseCase;
use Src\Contexts\State\Application\UseCases\GetStateByIdUseCase;
use Src\Contexts\State\Application\UseCases\GetStateByCveentUseCase;
use Src\Contexts\State\Application\UseCases\UpdateStateUseCase;
use Src\Contexts\State\Application\Services\GetMunicipalitiesFromInegiService;
use Src\Contexts\State\Applications\Services\SyncStatesFromInegiService;

class StateController extends Controller
{
    public function __construct(
        private readonly ListStatesUseCase $listStatesUseCase,
        private readonly GetStateByIdUseCase $getStateByIdUseCase,
        private readonly GetStateByCveentUseCase $getStateByCveentUseCase,
        private readonly UpdateStateUseCase $updateStateUseCase,
        private readonly GetMunicipalitiesFromInegiService $getMunicipalitiesFromInegiService,
        private readonly SyncStatesFromInegiService $syncStatesFromInegiService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index(PaginationRequest $request)
    {
        $paginationOptions = $request->toPaginationOptions();
        $pagination = $this->listStatesUseCase->execute($paginationOptions);

        return response()->json($pagination);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function sync()
    {
        $this->syncStatesFromInegiService->execute();
        return response()->json(['message' => __('api.states.sync_success')]);
    }

    /**
     * Display cities of the specified resource.
     */
    public function cities(string $id)
    {
        $state = $this->getStateByIdUseCase->execute($id);

        if ($state === null) {
            return response()->json(['message' => __('api.states.not_found')], 404);
        }

        $municipalities = $this->getMunicipalitiesFromInegiService->execute($state->cve_ent);

        return response()->json($municipalities);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $state = $this->getStateByIdUseCase->execute($id);

        if ($state === null) {
            return response()->json(['message' => __('api.states.not_found')], 404);
        }

        return response()->json($state);
    }
    
}
