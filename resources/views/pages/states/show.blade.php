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
                    <div class="card-header bg-dark text-white">Municipios</div>
                    <div class="card-body">

                        <!-- Standard HTML table layout shell -->
                        <table id="cities-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Clave de Entidad</th>
                                    <th>Clave de Municipio</th>
                                    <th>Nombre </th>
                                    <th>Capital </th>
                                    <th>Población total del municipio</th>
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
