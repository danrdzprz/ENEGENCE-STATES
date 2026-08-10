<?php

/*
    |--------------------------------------------------------------------------
    | App response messages line
    |--------------------------------------------------------------------------
    |
    | The following language lines are used by the api responses.
    |
    |
    |
    */

return [
    'common' => [
        'controller_error' => 'Hubo un error.',
        'permissions' => [
            'denied' => 'Lo sentimos, acceso denegado',
        ],
        'back' => 'Regresar',
    ],
    'states' => [
        'index' => [
            'title' => 'Estados',
            'description' => 'Listado de estados',
            'sync_button' => 'Sincronizar estados',
            'table_headers' => [
                'key' => 'Clave',
                'name' => 'Nombre del estado',
                'total_population' => 'Población total del estado',
            ],
        ],
        'show' => [
            'title' => 'Municipios del estado :state',
            'description' => 'Detalles del estado',
            'cities' => 'Municipios',
            'details' => 'Detalles',
            'state_code' => 'Clave:',
            'state_name' => 'Nombre del Estado:',
            'population' => 'Población:',
            'female_population' => 'Población femenina:',
            'male_population' => 'Población masculina:',
            'population_chart' => 'Población por género',
            'table_headers' => [
                'key' => 'Clave',
                'name' => 'Nombre ',
                'total_population' => 'Población',
            ],
        ],
    ],
    
];
