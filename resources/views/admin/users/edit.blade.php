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
        'name' => 'Editar'
    ],
]">

    <x-wire-card>
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <x-wire-input name="name" label="Nombre" :value="old('name', $user->name)" placeholder="Ingrese el nombre del usuario" />
                <div class="grid lg:grid-cols-2 gap-4">
                    <x-wire-input name="email" label="Correo" type="email" :value="old('email', $user->email)" placeholder="Ingrese el correo" />
                    <x-wire-input name="document" label="Documento" :value="old('document', $user->document)" placeholder="Ingrese el documento del usuario" />
                    <x-wire-input name="phone" label="Telefono" :value="old('phone', $user->phone)" placeholder="Ingrese el telefono del usuario" />
                    <x-wire-input name="address" label="Dirección" :value="old('address', $user->address)" placeholder="Ingrese la dirección del usuario" />
                    <x-wire-input name="password" label="Nueva contraseña" type="password" placeholder="Ingrese la contraseña del usuario" />
                    <x-wire-input name="password_confirmation" label="Confirmar contraseña" type="password" placeholder="Confirme la contraseña del usuario" />
                </div>

                <x-wire-native-select name="role_id" label="Rol a asignar">
                    <option value="" disabled>Seleccione un rol...</option>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}" @selected(old('role_id', $user->roles->first()->id) == $rol->id)>{{ $rol->name }}</option>
                    @endforeach
                </x-wire-native-select>

                <div class="flex justify-end">
                    <x-wire-button type="submit">
                        <i class="fa-solid fa-pen"></i> Actualizar usuario
                    </x-wire-button>
                </div>
            </div>
        </form>
    </x-wire-card>
</x-admin-layout>