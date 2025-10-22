<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Doctor;

class ScheduleManager extends Component
{
    public Doctor $doctor;
    public $schedule = [];
    public $days = [];

    public $appointment_duration;
    public $start_time;
    public $end_time;

    public $intervals;

    public function mount()
    {
        $this->days = config('schedule.days');
        $this->appointment_duration = config('schedule.appointment_duration');
        $this->start_time = config('schedule.start_time');
        $this->end_time = config('schedule.end_time');

        $this->intervals = 60 / $this->appointment_duration;
        $this->initializeSchedule();
    }

    #[Computed()]
    public function hourBlocks()
    {
        return CarbonPeriod::create(
            Carbon::createFromTimeString($this->start_time),
            '1 hour',
            Carbon::createFromTimeString($this->end_time),
        )->excludeEndDate();
    }

    function initializeSchedule() {
        $schedules = $this->doctor->schedules;
        
        foreach ($this->hourBlocks as $hour) {
            $period = CarbonPeriod::create(
                $hour->copy(),
                $this->appointment_duration . ' minutes',
                $hour->copy()->addHour()
            );
            
            foreach ($period as $time) {
                foreach ($this->days as $index => $day) {
                    $this->schedule[$index][$time->format('H:i:s')] = $schedules->contains(function ($schedule) use ($index, $time) {
                        return $schedule->day_of_week == $index && $schedule->start_time->format('H:i:s') == $time->format('H:i:s');
                    });
                }
            }
        }
    }

    public function save()
    {
        $this->doctor->schedules()->delete();
        foreach ($this->schedule as $day_of_week => $intervals) {
            foreach ($intervals as $start_time => $is_available) {
                if ($is_available) {
                    $this->doctor->schedules()->create([
                        'day_of_week' => $day_of_week,
                        'start_time' => $start_time,
                    ]);
                }
            }
        }

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Horario guardado exitosamente',
            'text'  => 'El horario del doctor ha sido actualizado.',
        ]);
    }

    public function render() {
        return view('livewire.admin.schedule-manager');
    }
}
