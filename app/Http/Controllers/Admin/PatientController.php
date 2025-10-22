<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\BloodType;
use Illuminate\Support\Facades\Gate;

class PatientController extends Controller
{
    public function index() {
        Gate::authorize('read_patient');
        return view('admin.patients.index');
    }

    public function edit(Patient $patient) {
        Gate::authorize('update_patient');
        $blood_types = BloodType::all();
        return view('admin.patients.edit', compact('patient', 'blood_types'));
    }

    public function update(Request $request, Patient $patient)
    {
        Gate::authorize('update_patient');
        $data = $request->validate([
            'blood_type_id' => 'nullable|exists:blood_types,id',
            'allergies' => 'nullable|string|max:255',
            'chronic_conditions' => 'nullable|string|max:255',
            'surgical_history' => 'nullable|string|max:255',
            'family_history' => 'nullable|string|max:255',
            'observations' => 'nullable|string|max:255',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:100',
        ]);

        $patient->update($data);
        return redirect()->route('admin.patients.edit', $patient)->with('swal', [
            'icon' => 'success',
            'title' => 'Paciente actualizado',
            'text' => 'Los datos del paciente se han actualizado correctamente.'
        ]);
    }
}