<?php

namespace Src\Contexts\State\Infrastructure\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Src\Shared\Infrastructure\Http\Requests\DataTablesRequest;


use Src\Contexts\State\Application\Services\GetMunicipalitiesFromInegiService;
use Src\Contexts\State\Application\Services\SyncStatesFromInegiService;
use Src\Contexts\State\Application\Services\GetStateByCveentService;
use Src\Contexts\State\Application\Services\ListStatesService;

class StateController extends Controller
{
    public function __construct(
        private readonly ListStatesService $listStatesService,
        private readonly GetStateByCveentService $getStateByCveentService,
        private readonly GetMunicipalitiesFromInegiService $getMunicipalitiesFromInegiService,
        private readonly SyncStatesFromInegiService $syncStatesFromInegiService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index(DataTablesRequest $request)
    {
        $paginationOptions = $request->toPaginationOptions();
        $pagination = $this->listStatesService->execute($paginationOptions);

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
        $municipalities = $this->getMunicipalitiesFromInegiService->execute($id);

        return response()->json($municipalities);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $state = $this->getStateByCveentService->execute($id);

        return response()->json($state);
    }
    
}
