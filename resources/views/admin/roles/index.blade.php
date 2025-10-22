<x-admin-layout title="Roles" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Roles'
    ]
]">
    @can('create_role')
        <x-slot name="action">
            <x-wire-button href="{{ route('admin.roles.create') }}" blue>
                <i class="fa-solid fa-plus"></i>
                Crear nuevo
            </x-wire-button>
        </x-slot>
    @endcan

    @livewire('admin.datatables.role-table')
</x-admin-layout>