<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentEnum;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function index() {
        Gate::authorize('read_appointment');
        return view('admin.appointments.index');
    }

    public function create() {
        Gate::authorize('create_appointment');
        return view('admin.appointments.create');
    }

    public function show(Appointment $appointment) {
        Gate::authorize('read_appointment');
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment) {
        Gate::authorize('update_appointment');
        return view('admin.appointments.edit', compact('appointment'));
    }
    
    public function destroy(Appointment $appointment) {
        Gate::authorize('delete_appointment');
        $appointment->status = AppointmentEnum::CANCELED;
        $appointment->save();
        return redirect()->route('admin.appointments.edit', $appointment)->with('swal', [
            'icon' => 'success',
            'title' => 'Cita cancelada',
            'text' => 'La cita ha sido cancelada correctamente.',
        ]);
    }

    public function consultation(Appointment $appointment) {
        Gate::authorize('update_appointment');
        return view('admin.appointments.consultation', compact('appointment'));
    }
}
