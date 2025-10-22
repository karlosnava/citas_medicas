<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('patients', function (Request $request) {
    return User::query()
            ->select('id', 'name', 'email')
            ->when(
                $request->search,
                fn (Builder $query) => $query
                    ->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
            )
            ->when(
                $request->exists('selected'),
                // fn (Builder $query) => $query->whereIn('id', $request->input('selected', [])),
                fn (Builder $query) => $query->whereHas('patient', function ($query) use ($request) {
                    $query->whereIn('id', $request->input('selected', []));
                }),
                fn (Builder $query) => $query->limit(10) 
            )
            ->whereHas('patient')->with('patient')
            ->orderBy('name')
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->patient->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ];
            });
})->name('api.patients.index');

Route::get('appointments', function (Request $request) {
    $appointments = Appointment::with(['patient.user', 'doctor.user'])
        ->whereBetween('date', [$request->start, $request->end])
        ->get();

    return $appointments->map(function ($appointment) {
        return [
            'id' => $appointment->id,
            'title' => $appointment->patient->user->name,
            'start' => $appointment->start->toIso8601String(),
            'end' => $appointment->end->toIso8601String(),
            'color' => $appointment->status->colorHex(),
            'extendedProps' => [
                'dateTime' => $appointment->start->format('d/m/Y H:i'),
                'patient' => $appointment->patient->user->name,
                'doctor' => $appointment->doctor->user->name,
                'status' => $appointment->status->label(),
                'color' => $appointment->status->color(),
                'url' => route('admin.appointments.consultation', $appointment),
            ]
        ];
    });
})->name('api.appointments.index');