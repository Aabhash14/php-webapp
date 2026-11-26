<?php

namespace App\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Low => 'bg-sky-50 text-sky-700 ring-sky-200',
            self::Medium => 'bg-violet-50 text-violet-700 ring-violet-200',
            self::High => 'bg-rose-50 text-rose-700 ring-rose-200',
        };
    }
}
