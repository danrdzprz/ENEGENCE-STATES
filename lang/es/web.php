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
        ],
        'show' => [
            'title' => 'Municipios del estado :state',
            'description' => 'Detalle del estado',
            'back' => 'Regresar',
            'details' => 'Detalles',
            'state_code' => 'Clave de Estado: :state_code',
            'state_name' => 'Nombre del Estado: :state_name',
            'population' => 'Población: :population',
            'female_population' => 'Población femenina: :female_population',
            'male_population' => 'Población masculina: :male_population',
            'population_chart' => 'Gráfica de población por género',
        ],
    ],
    
];
