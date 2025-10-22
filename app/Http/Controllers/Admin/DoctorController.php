<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Speciality;
use Illuminate\Support\Facades\Gate;

class DoctorController extends Controller
{
    public function index() {
        Gate::authorize('read_doctor');
        return view('admin.doctors.index');
    }

    public function edit(Doctor $doctor) {
        Gate::authorize('update_doctor');
        $specialities = Speciality::all();
        return view('admin.doctors.edit', compact('doctor', 'specialities'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        Gate::authorize('update_doctor');
        $data = $request->validate([
            'speciality_id' => 'nullable|exists:specialities,id',
            'medical_license' => 'nullable|string|max:255|unique:doctors,medical_license,' . $doctor->id,
            'biography' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $doctor->update($data);
        return redirect()->route('admin.doctors.edit', $doctor)->with('swal', [
            'icon' => 'success',
            'title' => 'Doctor actualizado',
            'text' => 'Los datos del doctor se han actualizado correctamente.',
        ]);
    }

    public function schedules(Doctor $doctor) {
        Gate::authorize('update_doctor');
        return view('admin.doctors.schedules', compact('doctor'));
    }
}