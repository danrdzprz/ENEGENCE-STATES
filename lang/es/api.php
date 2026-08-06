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
        'model'=>[
            // 'not_available' => 'No existe el registro. :name no encontrado, :id',
            'not_available' => 'No existe el registro para :name con ID :id',
            'not_found' => 'No existe el registro',
        ]
    ],
    'states' => [
        'not_found' => 'Estado no encontrado.',
        'sync_success' => 'Estados sincronizados correctamente.',
    ],
    'municipalities' => [
        'sync_success' => 'Municipios sincronizados correctamente.',
    ],
];
