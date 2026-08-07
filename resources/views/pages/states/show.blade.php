@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row mb-2">
            <div class="col-md-8 ml-md-auto">
                {{-- add an arrow icon to return --}}
                <a href="{{ route('web.states.index') }}" class="btn btn-outline-primary mb-3">
                    <i class="bi bi-arrow-left"></i> {{ __('web.common.back') }}
                </a>
                
                <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                    
                    
                    <div class="col p-4 d-flex flex-column position-static">
                        <h1>{{ __('web.states.show.title', ['state' => $state->nomgeo ?? '']) }}</h1>
                        {{ __('web.states.show.description', ['state' => $state->nomgeo ?? '']) }}
                    </div>
                </div>
            </div>
            
        </div>
        {{-- show state details --}}

        <div class="row mb-2">
            <div class="col-md-8 ml-md-auto">
                <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                    <div class="col p-4 d-flex flex-column position-static">
                        <h1>{{ __('web.states.show.details') }}</h1>
                        <ul>
                            <li>{{ __('web.states.show.state_code', ['state_code' => $state->cve_ent ?? '']) }}</li>
                            <li>{{ __('web.states.show.state_name', ['state_name' => $state->nomgeo ?? '']) }}</li>
                            <li>{{ __('web.states.show.population', ['population' => $state->pobtot ?? '']) }}</li>
                            <li>{{ __('web.states.show.female_population', ['female_population' => $state->pobfem ?? '']) }}</li>
                            <li>{{ __('web.states.show.male_population', ['male_population' => $state->pobmas ?? '']) }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="container mt-5">
                <div class="card">
                    <div class="card-body">
                        <table id="cities-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Clave de Entidad</th>
                                    <th>Clave de Municipio</th>
                                    <th>Nombre </th>
                                    <th>Capital </th>
                                    <th>Población</th>
                                </tr>
                            </thead>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>

<script>
    window.Laravel = {
        state: @json($state ?? [])
    };
</script>

@vite('resources/js/pages/cities.js')


@endsection
