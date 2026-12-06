<?php

namespace App\Enums;

enum ProgramLessonStatus: string
{
    case Pending = 'pending';
    case Completed = 'completed';

    public function label(): string
    {
        return __(match ($this) {
            self::Pending => 'À faire',
            self::Completed => 'Terminée',
        });
    }
}
