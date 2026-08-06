@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row mb-2">
            <div class="col-md-8 ml-md-auto">
                <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                    <div class="col p-4 d-flex flex-column position-static">

                    </div>
                </div>
            </div>

            <div class="col-md-4 ml-md-auto">
                <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                    <div class="col p-4 d-flex flex-column position-static">

                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="container mt-5">
                <div class="card">
                    <div class="card-header bg-dark text-white">Estados</div>
                    <div class="card-body">

                        <!-- Standard HTML table layout shell -->
                        <table id="states-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Clave geoestadística</th>
                                    <th>Clave del AGEE</th>
                                    <th>Nombre del estado</th>
                                    <th>Población total del estado</th>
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
