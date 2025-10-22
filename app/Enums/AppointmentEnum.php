<?php

namespace App\Enums;

enum AppointmentEnum: int
{
    case SCHEDULED = 1;
    case COMPLETED = 2;
    case CANCELED = 3;

    public function label() {
        return match($this) {
            self::SCHEDULED => 'Agendada',
            self::COMPLETED => 'Completada',
            self::CANCELED => 'Cancelada',
        };
    }

    public function color() {
        return match($this) {
            self::SCHEDULED => 'blue',
            self::COMPLETED => 'green',
            self::CANCELED => 'red',
        };
    }
    
    public function colorHex() {
        return match($this) {
            self::SCHEDULED => '#007bff',
            self::COMPLETED => '#28a745',
            self::CANCELED => '#dc3545',
        };
    }

    public function isEditable(): bool {
        return $this === self::SCHEDULED;
    }
}
