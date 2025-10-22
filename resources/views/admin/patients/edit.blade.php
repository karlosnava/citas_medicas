<x-admin-layout title="Editar paciente" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Pacientes',
        'href' => route('admin.patients.index')
    ],
    [
        'name' => 'Editar paciente',
    ],
]">

    <form action="{{ route('admin.patients.update', $patient) }}" method="POST">
        @csrf
        @method('PUT')

        <x-wire-card class="mb-8">
            <div class="lg:flex lg:items-center lg:justify-between">
                <div class="flex items-center space-x-5">
                    <img src="{{ $patient->user->profile_photo_url }}" class="h-20 w-20 rounded-full object-cover object-center" alt="{{ $patient->user->name }}">
                    <div>
                        <p class="text-2xl font-bold text-gray-700">{{ $patient->user->name }}</p>
                        <p class="text-sm font-semibold text-gray-500">Documento: {{ $patient->user->document ?? 'N/A' }}</p>
                    </div>
                </div>
    
                <div class="flex space-x-3 mt-6 lg:mt-0">
                    <x-wire-button outline gray href="{{ route('admin.patients.index') }}">Regresar</x-wire-button>
                    <x-wire-button type="submit"><i class="fa-solid fa-check"></i> Guardar cambios</x-wire-button>
                </div>
            </div>
        </x-wire-card>

        {{-- Tabs --}}
        <x-wire-card>
            <x-tabs activeTab="datos-personales" >
                <x-slot name="header">
                    <x-tab-link tab="datos-personales">
                        <i class="fa-solid fa-user me-2"></i> Datos personales
                    </x-tab-link>
                    <x-tab-link tab="antecedentes">
                        <i class="fa-solid fa-file-medical me-2"></i> Antecedentes
                    </x-tab-link>
                    <x-tab-link tab="informacion-general">
                        <i class="fa-solid fa-info me-2"></i> Información general
                    </x-tab-link>
                    <x-tab-link tab="contacto-emergencia">
                        <i class="fa-solid fa-heart me-2"></i> Contacto de emergencia
                    </x-tab-link>
                </x-slot>

                {{-- Datos personales --}}
                <x-tab-content tab="datos-personales">
                    <x-wire-alert info title="Edición de usuario" class="mb-4">
                        <p>Para editar esta información dirigete al <a href="{{ route('admin.users.edit', $patient) }}" class="text-blue-500 underline" target="_blank">perfil del usuario</a> asociado al paciente.</p>
                    </x-wire-alert>

                    <div class="grid lg:grid-cols-2 gap-4">
                        <div>
                            <span class="text-gray-500 font-semibold text-sm">Correo:</span>
                            <span class="text-gray-900 text-sm ml-1">{{ $patient->user->email ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 font-semibold text-sm">Telefono: </span>
                            <span class="text-gray-900 text-sm ml-1">{{ $patient->user->phone ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 font-semibold text-sm">Dirección: </span>
                            <span class="text-gray-900 text-sm ml-1">{{ $patient->user->address ?? 'N/A' }}</span>
                        </div>
                    </div>
                </x-tab-content>

                {{-- Antecedentes --}}
                <x-tab-content tab="antecedentes">
                    <div class="grid lg:grid-cols-2 gap-4">
                        <div>
                            <x-wire-textarea label="Alergias conocidas" name="allergies" class="w-full" placeholder="Escribe las alergias del paciente...">
                                {{ old('allergies', $patient->allergies) }}
                            </x-wire-textarea>
                        </div>
                        <div>
                            <x-wire-textarea label="Enfermedades crónicas" name="chronic_conditions" class="w-full" placeholder="Escribe las enfermedades crónicas del paciente...">
                                {{ old('chronic_conditions', $patient->chronic_conditions) }}
                            </x-wire-textarea>
                        </div>
                        <div>
                            <x-wire-textarea label="Antecedentes quirúrgicos" name="surgical_history" class="w-full" placeholder="Escribe otros antecedentes quirúrgicos del paciente...">
                                {{ old('surgical_history', $patient->surgical_history) }}
                            </x-wire-textarea>
                        </div>
                        <div>
                            <x-wire-textarea label="Antecedentes familiares" name="family_history" class="w-full" placeholder="Escribe otros antecedentes familiares del paciente...">
                                {{ old('family_history', $patient->family_history) }}
                            </x-wire-textarea>
                        </div>
                    </div>
                </x-tab-content>

                {{-- Información general --}}
                <x-tab-content tab="informacion-general">
                    <x-wire-native-select label="Tipo de sangre" name="blood_type_id" class="mb-4">
                        <option value="">Seleccione un tipo de sangre</option>
                        @foreach($blood_types as $blood_type)
                            <option value="{{ $blood_type->id }}" @selected($blood_type->id === $patient->blood_type_id)>
                                {{ $blood_type->name }}
                            </option>
                        @endforeach
                    </x-wire-native-select>

                    <x-wire-textarea label="Notas adicionales" name="observations" placeholder="Escribe notas adicionales sobre el paciente...">
                        {{ old('observations', $patient->observations) }}
                    </x-wire-textarea>
                </x-tab-content>

                {{-- Contacto de emergencia --}}
                <x-tab-content tab="contacto-emergencia">
                    <div class="space-y-4">
                        <x-wire-input label="Nombre del contacto" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" placeholder="Escribe el nombre del contacto de emergencia..." />
                        <x-wire-input label="Teléfono del contacto" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}" placeholder="Escribe el teléfono del contacto de emergencia..." />
                        <x-wire-input label="Relación con el paciente" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $patient->emergency_contact_relationship) }}" placeholder="Escribe la relación con el paciente..." />
                    </div>
                </x-tab-content>
            </x-tabs>
        </x-wire-card>
    </form>
</x-admin-layout>