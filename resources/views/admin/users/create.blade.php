<x-admin-layout title="Usuarios" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Usuarios',
        'href' => route('admin.users.index'),
    ],
    [
        'name' => 'Crear nuevo'
    ],
]">
    <x-wire-card>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="space-y-4">
                <x-wire-input name="name" label="Nombre" :value="old('name')" placeholder="Ingrese el nombre del usuario" />
                <div class="grid lg:grid-cols-2 gap-4">
                    <x-wire-input name="email" label="Correo" type="email" :value="old('email')" placeholder="Ingrese el correo" />
                    <x-wire-input name="document" label="Documento" :value="old('document')" placeholder="Ingrese el documento del usuario" />
                    <x-wire-input name="phone" label="Telefono" :value="old('phone')" placeholder="Ingrese el telefono del usuario" />
                    <x-wire-input name="address" label="Dirección" :value="old('address')" placeholder="Ingrese la dirección del usuario" />
                    <x-wire-input name="password" label="Contraseña" type="password" placeholder="Ingrese la contraseña del usuario" />
                    <x-wire-input name="password_confirmation" label="Confirmar contraseña" type="password" placeholder="Confirme la contraseña del usuario" />
                </div>

                <x-wire-native-select name="role_id" label="Rol a asignar">
                    <option value="" disabled>Seleccione un rol...</option>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}" @selected(old('role_id') == $rol->id)>{{ $rol->name }}</option>
                    @endforeach
                </x-wire-native-select>

                <div class="flex justify-end">
                    <x-wire-button type="submit">
                        <i class="fa-solid fa-plus"></i> Crear usuario
                    </x-wire-button>
                </div>
            </div>
        </form>
    </x-wire-card>
</x-admin-layout>