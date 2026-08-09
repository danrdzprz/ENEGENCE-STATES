@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="row">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <p class="h1 text-primary text-uppercase">{{ __('web.states.index.title') }}</p>
                <button type="button" class="btn btn-primary" id="sync-states-button">{{ __('web.states.index.sync_button') }}</button>
            </div>

            <div class="container">
                <div class="card">
                    <div class="card-body">

                        <!-- Standard HTML table layout shell -->
                        <table id="states-table" class="table table-striped table-bordered table-bordered dt-responsive nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>{{ __('web.states.index.table_headers.geo_key') }}</th>
                                    <th>{{ __('web.states.index.table_headers.agee_key') }}</th>
                                    <th>{{ __('web.states.index.table_headers.name') }}</th>
                                    <th>{{ __('web.states.index.table_headers.total_population') }}</th>
                                </tr>
                            </thead>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>

    @vite('resources/js/pages/states.js')

@endsection
