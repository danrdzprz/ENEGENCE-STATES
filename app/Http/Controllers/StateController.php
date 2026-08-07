<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Src\Contexts\State\Application\Services\GetStateByCveentService;

class StateController extends Controller
{
    public function __construct(
        private readonly GetStateByCveentService $getStateByCveentService,
    )
    {
       
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.states.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $state = $this->getStateByCveentService->execute($id);

        return view('pages.states.show', compact('state') );
    }
    
}
