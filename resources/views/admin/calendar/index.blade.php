<x-admin-layout title="Calendario" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Calendario',
    ],
]">
    @push('css')
        <style>
            .fc-event{ cursor: pointer }
        </style>
    @endpush

    <div x-data="data()">
        <div x-ref='calendar'></div>

        <x-wire-modal-card title="Cita médica" name="appointmentModal" width="md" align="center">
            <div>
                <strong>Fecha y hora:</strong>
                <span x-text="selectedEvent.dateTime"></span>
            </div>
            <div>
                <strong>Paciente:</strong>
                <span x-text="selectedEvent.patient"></span>
            </div>
            <div>
                <strong>Médico:</strong>
                <span x-text="selectedEvent.doctor"></span>
            </div>
            <div>
                <strong>Estado:</strong>
                <span x-text="selectedEvent.status"></span>
            </div>

            <hr class="my-3">
            <a x-bind:href="selectedEvent.url">
                <x-wire-button class="w-full">Gestionar cita</x-wire-button>
            </a>
        </x-wire-modal-card>
    </div>

    @push('js')
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js'></script>

        <script>
            function data() {
                return {
                    selectedEvent: {
                        dateTime: null,
                        patient: null,
                        doctor: null,
                        status: null,
                        color: null,
                        url: null,
                    },
                    openModal(info) {
                        this.selectedEvent = {
                            dateTime: info.event.extendedProps.dateTime,
                            patient: info.event.extendedProps.patient,
                            doctor: info.event.extendedProps.doctor,
                            status: info.event.extendedProps.status,
                            color: info.event.extendedProps.color,
                            url: info.event.extendedProps.url,
                        };
                        $openModal('appointmentModal')
                    },
                    init() {
                        var calendarEl = this.$refs.calendar;
                        var calendar = new FullCalendar.Calendar(calendarEl, {
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
                            },
                            locale: 'es',
                            buttonText: {
                                today: 'Hoy',
                                month: 'Mes',
                                week: 'Semana',
                                day: 'Dia',
                                list: 'Lista',
                            },
                            allDayText: 'Todo el día',
                            noEventsText: 'No hay citas para mostrar',
                            initialView: 'timeGridWeek',
                            slotDuration: "00:" + {{ config('schedule.appointment_duration') }} + ":00",
                            slotMinTime: "{{ config('schedule.start_time') }}",
                            slotMaxTime: "{{ config('schedule.end_time') }}",
                            scrollTime: "{{ date('H:i:s') }}",

                            events: {
                                url: "{{ route('api.appointments.index') }}",
                                failure: function () {
                                    alert("Hubo un error al obtener las citas.");
                                }
                            },
                            eventClick: (info) => this.openModal(info),
                        });
                        calendar.render();
                    }
                }
            }
        </script>
    @endpush
</x-admin-layout>