<x-admin-layout title="Agregar consulta" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Citas',
        'href' => route('admin.appointments.index'),
    ],
    [
        'name' => 'Agregar consulta',
    ],
]">
    @livewire('admin.consultation-manager', ['appointment' => $appointment])
</x-admin-layout>