@extends('layouts.app')

@section('header')
    <style>
        /* Visual cue indicating hover functionality */
        .popover-metric-cell {
            cursor: pointer;
            text-decoration: underline dotted #0d6efd;
            font-weight: 500;
        }

        /* Custom min-width for the popover to prevent text cramping */
        .custom-popover {
            --bs-popover-max-width: 280px;
        }
    </style>
@endsection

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
                <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                    <div class="col p-4 d-flex flex-column position-static">
                        <h1>{{ __('web.states.show.population_chart') }}</h1>
                        <canvas id="populationChart" width="400" height="200"></canvas>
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
                            <li>{{ __('web.states.show.population', ['population' => number_format($state->pob_total ?? 0)]) }}</li>
                            <li>{{ __('web.states.show.female_population', ['female_population' => number_format($state->pob_femenina ?? 0)]) }}
                            </li>
                            <li>{{ __('web.states.show.male_population', ['male_population' => number_format($state->pob_masculina ?? 0)]) }}
                            </li>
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
