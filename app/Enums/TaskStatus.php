<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'To do',
            self::InProgress => 'In progress',
            self::Done => 'Done',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Todo => 'bg-slate-100 text-slate-700 ring-slate-200',
            self::InProgress => 'bg-amber-50 text-amber-800 ring-amber-200',
            self::Done => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        };
    }
}
