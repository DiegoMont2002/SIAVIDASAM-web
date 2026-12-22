<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mensajes de validación en español
    |--------------------------------------------------------------------------
    |
    | Solo se traducen las reglas que el sistema emplea y las de uso general.
    | Cualquier clave ausente se resuelve con el idioma de reserva declarado en
    | APP_FALLBACK_LOCALE, de modo que nunca se muestra la clave en bruto.
    |
    */

    'accepted'         => 'Debe aceptar el campo :attribute.',
    'after'            => 'El campo :attribute debe ser una fecha posterior a :date.',
    'before'           => 'El campo :attribute debe ser una fecha anterior a :date.',
    'boolean'          => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed'        => 'La confirmación del campo :attribute no coincide.',
    'current_password' => 'La contraseña es incorrecta.',
    'date'             => 'El campo :attribute no es una fecha válida.',
    'different'        => 'Los campos :attribute y :other deben ser diferentes.',
    'email'            => 'Escriba un correo electrónico válido.',
    'exists'           => 'El valor seleccionado en :attribute no es válido.',
    'filled'           => 'El campo :attribute no puede quedar vacío.',
    'image'            => 'El campo :attribute debe ser una imagen.',
    'in'               => 'El valor seleccionado en :attribute no es válido.',
    'integer'          => 'El campo :attribute debe ser un número entero.',
    'lowercase'        => 'El campo :attribute debe escribirse en minúsculas.',
    'not_in'           => 'El valor seleccionado en :attribute no es válido.',
    'numeric'          => 'El campo :attribute debe ser un número.',
    'present'          => 'El campo :attribute debe estar presente.',
    'prohibited'       => 'El campo :attribute está prohibido.',
    'regex'            => 'El formato del campo :attribute no es válido.',
    'required'         => 'El campo :attribute es obligatorio.',
    'same'             => 'Los campos :attribute y :other deben coincidir.',
    'string'           => 'El campo :attribute debe ser una cadena de texto.',
    'unique'           => 'Ese :attribute ya está registrado.',
    'uploaded'         => 'No fue posible cargar el campo :attribute.',
    'url'              => 'El formato del campo :attribute no es válido.',

    'max' => [
        'array'   => 'El campo :attribute no debe tener más de :max elementos.',
        'file'    => 'El campo :attribute no debe pesar más de :max kilobytes.',
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string'  => 'El campo :attribute no debe tener más de :max caracteres.',
    ],

    'min' => [
        'array'   => 'El campo :attribute debe tener al menos :min elementos.',
        'file'    => 'El campo :attribute debe pesar al menos :min kilobytes.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],

    'size' => [
        'array'   => 'El campo :attribute debe contener :size elementos.',
        'file'    => 'El campo :attribute debe pesar :size kilobytes.',
        'numeric' => 'El campo :attribute debe ser :size.',
        'string'  => 'El campo :attribute debe tener :size caracteres.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Nombres legibles de los campos
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name'                  => 'nombre',
        'email'                 => 'correo electrónico',
        'password'              => 'contraseña',
        'password_confirmation' => 'confirmación de la contraseña',
        'current_password'      => 'contraseña actual',
        'remember'              => 'recordatorio de sesión',
        'grupo_poblacional'     => 'grupo poblacional',
        'periodo'               => 'periodo',
    ],

];
