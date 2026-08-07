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
            <div class="col-md-12">

                <a href="{{ route('web.states.index') }}" class="btn btn-outline-primary mb-3">
                    <i class="bi bi-arrow-left"></i> {{ __('web.common.back') }}
                </a>


                <div class="col d-flex mt-3 flex-column position-static">
                    <p class="h1">{{ $state->nomgeo ?? '' }}</p>
                </div>

            </div>

        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-9 d-flex flex-column position-static">
                        <p class="h4">{{ __('web.states.show.description') }}</p>


                        <div class="row">
                            <div class="col">

                                <div class="d-flex flex-row">
                                    <p class="me-2"><strong>{{ __('web.states.show.state_code') }}</strong></p>
                                    <p class="text-body-secondary">{{ $state->cve_ent ?? '' }}</p>
                                </div>
                                <div class="d-flex flex-row">
                                    <p class="me-2"><strong>{{ __('web.states.show.state_name') }}</strong></p>
                                    <p class="text-body-secondary">{{ $state->nomgeo ?? '' }}</p>
                                </div>
                                <div class="d-flex flex-row">
                                    <p class="me-2"><strong>{{ __('web.states.show.population') }}</strong></p>
                                    <p class="text-body-secondary">{{ number_format($state->pob_total ?? 0) }}</p>
                                </div>

                            </div>
                            <div class="col">
                                <div class="d-flex flex-row">
                                    <p class="me-2"><strong>{{ __('web.states.show.female_population') }}</strong></p>
                                    <p class="text-body-secondary">{{ number_format($state->pob_femenina ?? 0) }}</p>
                                </div>
                                <div class="d-flex flex-row">
                                    <p class="me-2"><strong>{{ __('web.states.show.male_population') }}</strong></p>
                                    <p class="text-body-secondary">{{ number_format($state->pob_masculina ?? 0) }}</p>
                                </div>
                            </div>
                        </div>
                      
                    </div>
                    <div class="col d-flex flex-column position-static">
                        <h4>{{ __('web.states.show.population_chart') }}</h4>
                        <canvas id="populationChart" width="100" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <p class="h4">{{ __('web.states.show.cities') }}</p>
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <table id="cities-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>{{ __('web.states.show.table_headers.geo_key') }}</th>
                                    <th>{{ __('web.states.show.table_headers.agee_key') }}</th>
                                    <th>{{ __('web.states.show.table_headers.name') }}</th>
                                    <th>{{ __('web.states.show.table_headers.total_population') }}</th>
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
