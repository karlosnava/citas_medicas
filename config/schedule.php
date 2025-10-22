<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Schedule Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for the schedule management.
    | This includes default appointment durations and available days.
    |
    */

    'appointment_duration' => 15, // En minutos

    'days' => [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        // 0 => 'Domingo',
    ],

    'start_time' => '08:00:00',

    'end_time' => '14:00:00',
];