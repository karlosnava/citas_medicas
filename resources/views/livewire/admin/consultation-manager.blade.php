<div>
    <x-wire-card class="mb-8">
        <div class="lg:flex lg:items-center lg:justify-between">
            <div class="flex items-center space-x-5">
                <img src="{{ $appointment->patient->user->profile_photo_url }}" class="h-20 w-20 rounded-full object-cover object-center" alt="{{ $appointment->patient->user->name }}">
                <div>
                    <p class="text-2xl font-bold text-gray-700">{{ $appointment->patient->user->name }}</p>
                    <p class="text-sm font-semibold text-gray-500">Documento: {{ $appointment->patient->user->document ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="lg:flex lg:space-x-3 space-y-2 lg:space-y-0 mt-4 lg:mt-0">
                <x-wire-button class="w-full lg:w-auto" outline gray x-on:click="$openModal('historyModal')">
                    <i class="fa-solid fa-notes-medical"></i> Ver historia
                </x-wire-button>
                <x-wire-button class="w-full lg:w-auto" outline gray x-on:click="$openModal('previousConsultationsModal')">
                    <i class="fa-solid fa-clock-rotate-left"></i> Consultas anteriores
                </x-wire-button>
            </div>
        </div>
    </x-wire-card>

    <x-wire-card>
        <x-tabs activeTab="consulta">
            <x-slot name="header">
                <x-tab-link tab="consulta">
                    <i class="fa-solid fa-notes-medical me-2"></i>
                    Consulta
                </x-tab>
                <x-tab-link tab="receta">
                    <i class="fa-solid fa-prescription-bottle-medical me-2"></i>
                    Receta
                </x-tab>
            </x-slot>

            <x-tab-content tab="consulta">
                <div class="space-y-4">
                    <x-wire-textarea label="Diagnóstico" wire:model="form.diagnosis" placeholder="Describa el diagnóstico del paciente aquí..." />
                    <x-wire-textarea label="Tratamiento" wire:model="form.treatment" placeholder="Describa el tratamiento del paciente aquí..." />
                    <x-wire-textarea label="Notas" wire:model="form.notes" placeholder="Notas adicionales" />
                </div>
            </x-tab-content>
    
            <x-tab-content tab="receta">
                <div class="space-y-4">
                    @forelse ($form['prescriptions'] as $index => $prescription)
                        <div class="bg-gray-50 p-4 rounded-lg border lg:flex gap-4 space-y-4 lg:space-y-0" wire:key="prescription-{{ $index }}">
                            <div class="flex-1">
                                <x-wire-input label="Medicamento" wire:model="form.prescriptions.{{ $index }}.medicine" placeholder="Ej. Amoxicilina 500mg" />
                            </div>

                            <div class="lg:w-32">
                                <x-wire-input label="Dosis" wire:model="form.prescriptions.{{ $index }}.dosage" placeholder="Ej. 1 cápsula" />
                            </div>

                            <div class="flex-1">
                                <x-wire-input label="Frecuencia" wire:model="form.prescriptions.{{ $index }}.frequency" placeholder="Ej. Cada 8 horas" />
                            </div>

                            <div class="flex-shrink-0 lg:pt-6.5">
                                <x-wire-mini-button sm red icon="trash"
                                    wire:click="removePrescription({{ $index }})"
                                    spinner="removePrescription({{ $index }})" />
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-500 py-2">
                            No hay medicamentos añadidos a la receta.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    <x-wire-button
                        wire:click="addPrescription"
                        spinner="addPrescription"
                        outline secondary>
                        <i class="fa-solid fa-plus mr-2"></i>
                        Añadir medicamento
                    </x-wire-button>
                </div>
            </x-tab-content>
        </x-tabs>

        <div class="flex justify-end mt-6">
            <x-wire-button
                wire:click="save"
                :disabled="!$appointment->status->isEditable()"
                spinner="save">
                <i class="fa-solid fa-check mr-2"></i> Guardar consulta
            </x-wire-button>
        </div>
    </x-wire-card>


    <x-wire-modal-card title="Historia médica del paciente" name="historyModal" width="5xl">
        <div class="grid lg:grid-cols-4 gap-6">
            <div>
                <p class="font-semibold text-gray-500 mb-1">Tipo de sangre: </p>
                <p class="font-semibold text-gray-800">{{ $patient->bloodType?->name ?? 'No registrado' }}</p>
            </div>
            
            <div>
                <p class="font-semibold text-gray-500 mb-1">Alergias: </p>
                <p class="font-semibold text-gray-800">{{ $patient->allergies ?? 'No registradas' }}</p>
            </div>
            
            <div>
                <p class="font-semibold text-gray-500 mb-1">Enfermedades crónicas: </p>
                <p class="font-semibold text-gray-800">{{ $patient->chronic_conditions ?? 'No registradas' }}</p>
            </div>
            
            <div>
                <p class="font-semibold text-gray-500 mb-1">Antedecentes quirúrgicos: </p>
                <p class="font-semibold text-gray-800">{{ $patient->surgical_history ?? 'No registradas' }}</p>
            </div>
        </div>

        <x-slot name="footer">
            <div class="flex justify-end">
                <a class="font-semibold text-blue-600 hover:text-blue-800" href="{{ route('admin.patients.edit', $patient->id) }}" target="_blank">Ver/Editar historica médica</a>
            </div>
        </x-slot>
    </x-wire-modal-card>

    <x-wire-modal-card title="Consultas anteriores" name="previousConsultationsModal" width="4xl">
        @forelse ($previousConsultations as $consultation)
            <a href="{{ route('admin.appointments.show', $consultation->appointment_id) }}" class="block p-5 rounded-lg shadow-md border-gray-200 hover:border-indigo-400 hover:shadow-indigo-100 transition-all duration-200" target="_blank">
                <div class="lg:flex justify-between items-center space-y-2 lg:space-y-0">
                    <div>
                        <p class="font-semibold color-gray-800 flex items-center">
                            <i class="fa-solid fa-calendar-days text-gray-500 mr-2"></i>
                            {{ $consultation->appointment->date->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            Atendido por:
                            Dr(a). {{ $consultation->appointment->doctor->user->name }}
                        </p>
                    </div>

                    <div>
                        <x-wire-button class="w-full lg:w-auto">Ver detalle</x-wire-button>
                    </div>
                </div>
            </a>
        @empty
            <div class="text-center py-10 rounded-xl border border-dashed">
                <i class="fa-solid fa-inbox text-4xl text-gray-300"></i>
                <p  class="mt-4 text-sm font-medium text-gray-500">
                    No se encontraron consultas anteriores para este paciente.
                </p>
            </div>
        @endforelse

        <x-slot name="footer">
            <div class="flex justify-end">
                <x-wire-button outline gray sm x-on:click="$closeModal('previousConsultationsModal')">
                    Cerrar
                </x-wire-button>
            </div>
        </x-slot>
    </x-wire-modal-card>
</div>
