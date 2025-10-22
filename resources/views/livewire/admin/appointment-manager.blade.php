<div x-data="data()">
    <x-wire-card class="mb-8">
        <p class="text-xl font-semibold mb-1 text-slate-800">Buscar disponibilidad</p>
        <p>Encuentra el horario adecuado para tu cita.</p>

        <div class="grid lg:grid-cols-4 gap-4 mt-4">
            <x-wire-input type="date" label="Fecha" wire:model="search.date" />
            
            <x-wire-select label="Hora" wire:model="search.hour">
                <option value="">Seleccione una hora</option>
                @foreach ($this->hourBlocks as $hour)
                    <x-wire-select.option
                        :label="$hour->format('H:i') . ' - ' . $hour->copy()->addHour()->format('H:i')"
                        :value="$hour->format('H:i:s')"
                    />
                @endforeach
            </x-wire-select>
                
            <x-wire-select label="Especialidad (opcional)" wire:model="search.speciality_id">
                <option value="">Seleccione una especialidad</option>
                @foreach ($this->specialities as $speciality)
                    <x-wire-select.option
                        :label="$speciality->name"
                        :value="$speciality->id"
                    />
                @endforeach
            </x-wire-select>
            
            <div>
                <x-wire-button class="w-full mt-6" :disabled="$appointmentEdit && !$appointmentEdit->status->isEditable()" wire:click="searchAvailability">
                    <i class="fa-solid fa-search"></i> Buscar disponibilidad
                </x-wire-button>
            </div>
        </div>
    </x-wire-card>
    
    @if ($appointment['date'])
        @if (count($availabilities))
            <div class="grid lg:grid-cols-3 gap-4 lg:gap-8">
                <div class="col-span-1 lg:col-span-2 space-y-6">
                    @foreach ($availabilities as $availability)
                        <x-wire-card>
                            <div class="flex items-center space-x-4">
                                <img src="{{ $availability['doctor']->user->profile_photo_url }}" alt="{{ $availability['doctor']->user->name }}" class="w-16 h-16 rounded-full object-cover">
                                <div>
                                    <p class="text-lg font-semibold text-slate-800">{{ $availability['doctor']->user->name }}</p>
                                    <p class="text-sm text-indigo-600 font-semibold">{{ $availability['doctor']->speciality?->name ?? 'Sin especialidad' }}</p>
                                </div>
                            </div>

                            <hr class="my-5">

                            <div>
                                <p class="text-sm text-slate-600 font-semibold mb-2">Horarios disponibles:</p>

                                <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-2">
                                    @foreach ($availability['schedules'] as $schedule)
                                        <li>
                                            <x-wire-button
                                                :disabled="$schedule['disabled']"
                                                :color="$schedule['disabled'] ? 'secondary' : 'primary'"
                                                x-on:click="selectSchedule({{ $availability['doctor']->id }}, '{{ $schedule['start_time'] }}')"
                                                x-bind:class="selected_schedules.doctor_id === {{ $availability['doctor']->id }} && selected_schedules.schedules.includes('{{ $schedule['start_time'] }}') ? 'opacity-50' : ''"
                                                class="w-full">{{ $schedule['start_time'] }}</x-wire-button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </x-wire-card>
                    @endforeach
                </div>

                <div class="col-span-1">
                    <x-wire-card>
                        <p class="text-xl font-semibold text-slate-800 mb-4">Resumen de la cita</p>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-500">
                                    Doctor: 
                                </span>
                                <span class="font-semibold text-slate-500">
                                    {{ $this->doctorName }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-slate-500">
                                    Fecha: 
                                </span>
                                <span class="font-semibold text-slate-500">
                                    {{ $appointment['date'] }}
                                </span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-slate-500">
                                    Horario: 
                                </span>
                                <span class="font-semibold text-slate-500">
                                    @if ($appointment['duration'])
                                        {{ $appointment['start_time'] }} - {{ $appointment['end_time'] }}
                                    @else
                                        No seleccionado
                                    @endif
                                </span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-slate-500">
                                    Duracion: 
                                </span>
                                <span class="font-semibold text-slate-500">
                                    {{ $appointment['duration'] ?: 0 }} minutos
                                </span>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="space-y-6">
                            @if (!$appointmentEdit && !auth()->user()->hasRole('Paciente'))
                                <x-wire-select label="Paciente"
                                    :async-data="route('api.patients.index')"
                                    :disabled="isset($appointmentEdit)"
                                    wire:model="appointment.patient_id"
                                    option-label="name"
                                    option-value="id"
                                    placeholder="Seleccione un paciente" />
                            @endif

                            <x-wire-textarea wire:model="appointment.reason" label="Motivo de la cita" placeholder="Describa el motivo de la cita..." />
                            <x-wire-button class="w-full" wire:click="save" spinner="save">
                                <i class="fa-solid fa-calendar-check"></i> Agendar cita
                            </x-wire-button>
                        </div>
                    </x-wire-card>
                </div>
            </div>
        @else
            <x-wire-alert type="info">
                <i class="fa-solid fa-circle-info"></i> No hay disponibilidad para la fecha y hora seleccionadas.
            </x-wire-alert>
        @endif
    @endif


    @push('js')
        <script>
            function data() {
                return {
                    selected_schedules: @entangle('selected_schedules').live,
                    selectSchedule(doctor_id, schedule) {
                        if (this.selected_schedules.doctor_id !== doctor_id) {
                            this.selected_schedules = {
                                doctor_id: doctor_id,
                                schedules: [schedule]
                            };
                            return;
                        }

                        let currentSchedules = this.selected_schedules.schedules;
                        let newSchedules = [];

                        if (currentSchedules.includes(schedule)) {
                            newSchedules = currentSchedules.filter(s => s !== schedule);
                        } else {
                            newSchedules = [...currentSchedules, schedule];
                        }

                        if (this.isContiguous(newSchedules)) {
                            this.selected_schedules = {
                                doctor_id: doctor_id,
                                schedules: newSchedules
                            };
                        } else {
                            this.selected_schedules = {
                                doctor_id: doctor_id,
                                schedules: [schedule]
                            };
                        }
                    },
                    isContiguous(schedules) {
                        if (schedules.length < 2) {
                            return true;
                        }

                        let sortedSchedules = schedules.sort();

                        for (let i = 0; i < sortedSchedules.length - 1; i++)
                        {
                            let currentTime = sortedSchedules[i];
                            let nextTime = sortedSchedules[i + 1];

                            if (this.calculateNextTime(currentTime) !== nextTime) {
                                return false;
                            }
                        }

                        return true;
                    },
                    calculateNextTime(time) {
                        let date = new Date(`1970-01-01T${time}`);
                        let appointment_duration = parseInt("{{ config('schedule.appointment_duration') }}");
                        date.setMinutes(date.getMinutes() + appointment_duration);
                        return date.toTimeString().split(' ')[0];
                    }
                }
            }
        </script>
    @endpush
</div>
