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
    ],
    'mail' => [
        'auth' => [
            'verification' => [
                'title' => 'Hola :name, ¡Bienvenido!',
                'action' => 'Para completar tu registro, por favor haz clic en el botón a continuación para verificar tu correo electrónico.',
                'action_button' => 'Confirmar correo electrónico',
                'help_message' => 'Si tienes alguna pregunta o necesitas ayuda, no dudes en contactarnos.',
                'message' => 'Si tiene problemas para hacer clic en el botón "Verificar dirección de correo electrónico", copie y pegue la siguiente URL en su navegador web:',
                'goodbye' => '¡Gracias por unirte!',
            ],
            'forgot_password' => [
                'title' => 'Hola :name',
                'action' => 'Está recibiendo este correo electrónico porque recibimos una solicitud de restablecimiento de contraseña para su cuenta.',
                'action_button' => 'Restablecer la contraseña',
                'subtitle' => 'Este enlace para restablecer la contraseña caducará en 60 minutos.',
                'message' => 'Si tiene problemas para hacer clic en el botón "Restablecer la contraseña", copie y pegue la siguiente URL en su navegador web:',
                'goodbye' => '¡Gracias por unirte!',
            ],
        ],
        'manager_new_quotation' => [
                'title' => 'Gracias por elegirnos.',
                'action' => 'El cliente :name ha solicitado una nueva cotización. A continuación, se detallan los elementos incluidos en la solicitud:',
                'action_button' => 'Ver las cotizaciones',
                'help_message' => 'En caso de ser necesario contactar al cliente a los siguientes datos:',
                'goodbye' => '¡Gracias por unirte!',
        ],
        'quotation' => [
                'title' => 'Gracias por elegirnos.',
                'action' => 'Revisa tu cuenta para poder darle seguimiento o mantente pendiente de tu correo electrónico.',
                'action_button' => 'Ver las cotizaciones',
                'message' => 'Si tiene problemas para hacer clic en el botón "Ver las cotizaciones", copie y pegue la siguiente URL en su navegador web:',
                'goodbye' => '¡Gracias por unirte!',
        ],
        'quotation_status' => [
            'title' => 'SOLICITUD DE COTIZACIÓN',
            'action' => 'Hola :name, hemos recibido tu solicitud de cotización. En breve un experto se contactará directamente contigo.',
            'action_button' => 'Ver las cotizaciones',
            'help_message' => 'Si tienes alguna pregunta o necesitas ayuda, no dudes en contactarnos.Puedes revisar el historial de tus cotizaciones en el siguiente enlace:',
            'message' => 'Si tiene problemas para hacer clic en el botón "Ver las cotizaciones", copie y pegue la siguiente URL en su navegador web:',
            'goodbye' => '¡Gracias por unirte!',
        ],
        'guest_quotation' => [
            'title' => 'Hola :name,',
            'action' => 'Hemos recibido tu cotización con el número de folio #:folio. En breve uno de nuestros agentes se contactará directamente contigo. A continuación puedes observar los detalles de la cotización.',
            'action_button' => 'Ver las cotizaciones',
            'help_message' => 'Si tienes alguna pregunta o necesitas ayuda, no dudes en contactarnos.',
            'goodbye' => '¡Gracias por unirte!',
        ],
    ],
    'sms' => [
        'quotation' => [
            'create' => 'Gracias por elegirnos. Ya estamos revisando tu cotización. Revisa tu cuenta para poder darle seguimiento o mantente pendiente de tu correo electrónico.',
        ],
    ],
    'quotation' => [
        'create' => [
            'success' => 'Cotización enviada exitosamente.',
        ],
        'delete' => [
            'success' => 'Cotización eliminado exitosamente.',
            'deletable' => 'No se puede eliminar esta cotización.',
        ],
    ],
    'wishlist' => [
        'append' => [
            'success' => 'Nuevo producto agregado a la lista de deseos.',
        ],
        'delete' => [
            'success' => 'Producto eliminado de la lista de deseos.',
        ],
    ],
    'auth' => [
        'register' => [
            'success' => 'Usuario creado con éxito, revisa tu correo para verificar tu cuenta.',
        ],
        'login' => [
            'success' => 'Sesión iniciada correctamente.',
            'failure' => 'Estas credenciales no coinciden con nuestros registros.',
            'verify' => 'Por favor verifica primero tu correo.',
            'password' => 'La contraseña proporcionada es incorrecta.',
        ],
        'update' => [
            'success' => 'Perfil actualizado exitosamente.',
            'deny' => 'Debes ser usuario autorizado para realizar esta acción.',
        ],
        'update_password' => [
            'success' => 'Contraseña actualizada exitosamente.',
            'deny' => 'Debes ser usuario autorizado para realizar esta acción.',
        ],
        'forgot_password' => [
            'success' => 'Instrucciones enviadas.',
        ],
        'reset_password' => [
            'success' => 'Contraseña actualizada.',
        ],
        'logout' => [
            'success' => 'Sesión cerrada correctamente.',
        ],
    ],
];
