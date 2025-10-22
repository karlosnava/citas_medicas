<x-admin-layout title="Editar doctor" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Doctores',
        'href' => route('admin.doctors.index'),
    ],
    [
        'name' => 'Editar doctor',
    ],
]">

    <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST">
        @csrf
        @method('PUT')

        <x-wire-card class="mb-8">
            <div class="lg:flex lg:items-center lg:justify-between">
                <div class="flex items-center space-x-5">
                    <img src="{{ $doctor->user->profile_photo_url }}" class="h-20 w-20 rounded-full object-cover object-center" alt="{{ $doctor->user->name }}">
                    <div>
                        <p class="text-2xl font-bold text-gray-700">{{ $doctor->user->name }}</p>
                        <p class="text-sm font-semibold text-gray-500">Licencia: {{ $doctor->medical_license ?? 'N/A' }}</p>
                    </div>
                </div>
    
                <div class="flex space-x-3 mt-6 lg:mt-0">
                    <x-wire-button outline gray href="{{ route('admin.doctors.schedules', $doctor) }}"><i class="fa fa-clock"></i> Horarios</x-wire-button>
                    <x-wire-button type="submit"><i class="fa-solid fa-check"></i> Guardar cambios</x-wire-button>
                </div>
            </div>
        </x-wire-card>

        <x-wire-card>
            <div class="space-y-4">
                <x-wire-native-select name="speciality_id" label="Especialidad">
                    <option value="" disabled>Seleccione una especialidad</option>
                    @foreach($specialities as $speciality)
                        <option value="{{ $speciality->id }}" @selected($speciality->id === old('speciality_id', $doctor->speciality_id))>
                            {{ $speciality->name }}
                        </option>
                    @endforeach
                </x-wire-native-select>

                <x-wire-input name="medical_license" label="Número de licencia médica" type="text" :value="old('medical_license', $doctor->medical_license)" placeholder="Ingrese el número de licencia médica" />
                
                <x-wire-textarea name="biography" label="Biografía" placeholder="Escriba una breve biografía del doctor">
                    {{ old('biography', $doctor->biography) }}
                </x-wire-textarea>

                <x-wire-native-select name="is_active" label="Estado">
                    <option value="1" @selected(old('is_active', $doctor->is_active) == 1)>Activo</option>
                    <option value="0" @selected(old('is_active', $doctor->is_active) == 0)>Inactivo</option>
                </x-wire-native-select>
            </div>
        </x-wire-card>
    </form>
</x-admin-layout>