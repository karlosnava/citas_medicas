<x-admin-layout title="Crear cita" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Citas',
        'href' => route('admin.appointments.index'),
    ],
    [
        'name' => 'Crear cita',
    ],
]">

    @livewire('admin.appointment-manager')
</x-admin-layout>