<?php

namespace App\Livewire\Admin\Datatables;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Appointment;

class AppointmentTable extends DataTableComponent
{
    // protected $model = Appointment::class;

    public function builder(): Builder {
        return Appointment::query()->with('patient.user', 'doctor.user');
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id"),
            Column::make("Paciente", "patient.user.name"),
            Column::make("Doctor", "doctor.user.name"),
            Column::make("Fecha", "date")
                ->format(function ($value) {
                    return $value->format('d/m/Y');
                })->sortable(),
            Column::make("Hora", "start_time")
                ->format(function ($value) {
                    return $value->format('H:i');
                }),
            Column::make("Hora fin", "end_time")
                ->format(function ($value) {
                    return $value->format('H:i');
                }),
            Column::make('Estado', "status")
                ->format(function ($value) {
                    return $value->label();
                })->sortable(),
            Column::make('Acciones')
                ->label(function ($row) {
                    return view('admin.appointments.actions', ['appointment' => $row]);
                }),
        ];
    }
}
