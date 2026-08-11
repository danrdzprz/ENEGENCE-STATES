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
            'sync_button' => 'Actualizar desde INEGI',
            'table_headers' => [
                'key' => 'Clave',
                'name' => 'Nombre del estado',
                'total_population' => 'Población total',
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
                'total_population' => 'Población total',
            ],
        ],
    ],
    'errors' => [
        '403' => [
            'title' => 'Acceso denegado',
            'description' => 'Lo sentimos, no tienes permiso para acceder a esta página.',
        ],
        '404' => [
            'title' => 'Página no encontrada',
            'description' => 'Lo sentimos, la página que buscas no existe.',
        ],
        '419' => [
            'title' => 'Página expirada',
            'description' => 'Lo sentimos, la página ha expirado.',
        ],
        '429' => [
            'title' => 'Demasiadas solicitudes',
            'description' => 'Lo sentimos, has realizado demasiadas solicitudes en un corto período de tiempo.',
        ],
        '500' => [
            'title' => 'Error interno del servidor',
            'description' => 'Lo sentimos, ha ocurrido un error interno del servidor.',
        ],
    ],
    
];
