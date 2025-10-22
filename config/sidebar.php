<?php

return [
    [
        'type' => 'link',
        'title' => 'Dashboard',
        'icon' => 'fa-solid fa-gauge',
        'href' => 'admin.dashboard',
        'active' => 'admin.dashboard',
        'can' => ['access_dashboard']
    ],
    [
        'type' => 'header',
        'title' => 'Gestión',
        'can' => ['read_role', 'read_user', 'read_patient', 'read_doctor', 'read_appointment', 'read_calendar']
    ],
    [
        'type' => 'link',
        'title' => 'Roles y permisos',
        'icon' => 'fa-solid fa-shield-halved',
        'href' => 'admin.roles.index',
        'active' => 'admin.roles.*',
        'can' => ['read_role']
    ],
    [
        'type' => 'link',
        'title' => 'Usuarios',
        'icon' => 'fa-solid fa-users',
        'href' => 'admin.users.index',
        'active' => 'admin.users.*',
        'can' => ['read_user']
    ],
    [
        'type' => 'link',
        'title' => 'Pacientes',
        'icon' => 'fa-solid fa-user-injured',
        'href' => 'admin.patients.index',
        'active' => 'admin.patients.*',
        'can' => ['read_patient']
    ],
    [
        'type' => 'link',
        'title' => 'Doctores',
        'icon' => 'fa-solid fa-user-md',
        'href' => 'admin.doctors.index',
        'active' => 'admin.doctors.*',
        'can' => ['read_doctor']
    ],
    [
        'type' => 'link',
        'title' => 'Citas médicas',
        'icon' => 'fa-solid fa-calendar-check',
        'href' => 'admin.appointments.index',
        'active' => 'admin.appointments.*',
        'can' => ['read_appointment']
    ],
    [
        'type' => 'link',
        'title' => 'Calendario',
        'icon' => 'fa-solid fa-calendar-days',
        'href' => 'admin.calendar.index',
        'active' => 'admin.calendar.*',
        'can' => ['read_calendar']
    ],
];
