<div x-data="data()">
    <x-wire-card>
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-semibold">Gestión de Horarios</h1>
            <x-wire-button wire:click="save"><i class="fa-solid fa-check"></i> Guardar horario</x-wire-button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">Dia/Hora</th>
                        @foreach ($days as $day)
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @foreach ($this->hourBlocks as $hour)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                <label>
                                    <input type="checkbox"
                                        x-on:click="toggleFullHourBlock('{{ $hour->format('H:i:s') }}', $el.checked)"
                                        :checked="isFullHourBlockChecked('{{ $hour->format('H:i:s') }}')"
                                        class="w-4 h-4 rounded border-gray-300 focus:ring-blue-500" />
                                    <span>{{ $hour->format('H:i') }}</span>
                                </label>
                            </td>

                            @foreach ($days as $dayNumber => $dayName)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex flex-col space-y-2">
                                        <label>
                                            <input type="checkbox"
                                                x-on:click="toggleHourBlock('{{ $dayNumber }}', '{{ $hour->format('H:i:s') }}', $el.checked)"
                                                :checked="isHourBlockChecked('{{ $dayNumber }}', '{{ $hour->format('H:i:s') }}')"
                                                class="w-4 h-4 rounded border-gray-300 focus:ring-blue-500" />
                                            <span>Todos</span>
                                        </label>

                                        @for ($i = 0; $i < $this->intervals; $i++)
                                            @php
                                                $startTime = $hour->copy()->addMinutes($i * $this->appointment_duration);
                                                $endTime = $startTime->copy()->addMinutes($this->appointment_duration);
                                            @endphp

                                            <label>
                                                <input type="checkbox"
                                                    x-model="schedule['{{ $dayNumber }}']['{{ $startTime->format('H:i:s') }}']"
                                                    class="w-4 h-4 rounded border-gray-300 focus:ring-blue-500" />
                                                <span>{{ $startTime->format('H:i') }} - {{ $endTime->format('H:i') }}</span>
                                            </label>
                                        @endfor
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-4">
            <x-wire-button wire:click="save"><i class="fa-solid fa-check"></i> Guardar horario</x-wire-button>
        </div>
    </x-wire-card>

    @push('js')
        <script>
            function data()
            {
                return {
                    schedule: @entangle('schedule'),
                    appointment_duration: @entangle('appointment_duration'),
                    intervals: @entangle('intervals'),
                    days: @entangle('days'),
                    toggleHourBlock(day, time, isChecked) {
                        let hour = new Date('1970-01-01T' + time);

                        for (let i = 0; i < this.intervals; i++) {
                            let startTime = new Date(hour.getTime() + (i * this.appointment_duration * 60000));
                            let formattedStartTime = startTime.toTimeString().split(' ')[0];

                            this.schedule[day][formattedStartTime] = isChecked;
                        }
                    },
                    isHourBlockChecked(day, time) {
                        let hour = new Date('1970-01-01T' + time);

                        for (let i = 0; i < this.intervals; i++) {
                            let startTime = new Date(hour.getTime() + (i * this.appointment_duration * 60000));
                            let formattedStartTime = startTime.toTimeString().split(' ')[0];
                            if (!this.schedule[day][formattedStartTime]) {
                                return false;
                            }
                        }

                        return true;
                    },
                    toggleFullHourBlock(hour, isChecked) {
                        Object.keys(this.days).forEach((indexDay) => {
                            this.toggleHourBlock(indexDay, hour, isChecked);
                        });
                    },
                    isFullHourBlockChecked(hour) {
                        return Object.keys(this.days).every((indexDay) => {
                            return this.isHourBlockChecked(indexDay, hour);
                        });
                    }
                }
            }
        </script>
    @endpush
</div>
