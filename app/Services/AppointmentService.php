<?php

namespace App\Services;

use App\Models\Doctor;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AppointmentService
{
    public function searchAvailability($date, $hour, $speciality_id)
    {
        $date = Carbon::parse($date);
        $hour_start = Carbon::parse($hour)->format('H:i:s');
        $hour_end = Carbon::parse($hour)->addHour()->format('H:i:s');

        $doctors = Doctor::whereHas('schedules', function ($q) use ($date, $hour_start, $hour_end) {
            $q->where('day_of_week', $date->dayOfWeek)
              ->where('start_time', '>=', $hour_start)
              ->where('start_time', '<', $hour_end);
        })
        ->whereHas('user', function ($query) {
            $query->role('doctor');
        })
        ->when($speciality_id, function ($q, $speciality_id) {
            return $q->where('speciality_id', $speciality_id);
        })
        ->with([
            'user',
            'speciality',
            'schedules' => function($q) use ($date, $hour_start, $hour_end) {
                $q->where('day_of_week', $date->dayOfWeek)
                    ->where('start_time', '>=', $hour_start)
                    ->where('start_time', '<', $hour_end);

            },
            'appointments' => function($q) use ($date, $hour_start, $hour_end) {
                $q->whereDate('date', $date)
                    ->where('start_time', '>=', $hour_start)
                    ->where('start_time', '<', $hour_end);
            }
        ])
        ->get();

        return $this->processResults($doctors);
    }

    public function processResults($doctors)
    {
        return $doctors->mapWithKeys(function ($doctor) {
            $schedules = $this->getAvailableSchedules($doctor->schedules, $doctor->appointments);
            
            return $schedules->contains('disabled', false)
                ? [
                    $doctor->id => [
                        'doctor' => $doctor,
                        'schedules' => $schedules,
                    ]
                ] : [];
        });
    }

    public function getAvailableSchedules($schedules, $appointments)
    {
        return $schedules->map(function ($schedule) use ($appointments) {

            $isBooked = $appointments->some(function ($appointment) use ($schedule) {
                $appointmentPeriod = CarbonPeriod::create(
                    $appointment->start_time,
                    config('schedule.appointment_duration') . ' minutes',
                    $appointment->end_time
                )->excludeEndDate();

                return $appointmentPeriod->contains($schedule->start_time);
            });

            return [
                'start_time' => $schedule->start_time->format('H:i:s'),
                'disabled' => $isBooked,
            ];
        });
    }
}