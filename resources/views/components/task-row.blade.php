@props(['task', 'showProject' => true])

<li class="flex items-center gap-4 px-4 py-3 sm:px-6" data-testid="task-row-{{ $task->id }}">
    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
        @csrf
        @method('PATCH')
        <button type="submit"
            @class([
                'flex size-5 items-center justify-center rounded-md border-2 transition',
                'border-emerald-500 bg-emerald-500 text-white' => $task->status->value === 'done',
                'border-slate-300 hover:border-indigo-500' => $task->status->value !== 'done',
            ])
            aria-label="{{ $task->status->value === 'done' ? 'Mark as not done' : 'Mark as done' }}"
            data-testid="toggle-task-{{ $task->id }}">
            @if ($task->status->value === 'done')
                <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-8 8a1 1 0 01-1.4 0l-4-4a1 1 0 111.4-1.4L8 12.6l7.3-7.3a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
            @endif
        </button>
    </form>

    <div class="min-w-0 flex-1">
        <a href="{{ route('tasks.show', $task) }}"
           @class(['block truncate text-sm font-medium hover:text-indigo-600', 'text-slate-400 line-through' => $task->status->value === 'done', 'text-slate-900' => $task->status->value !== 'done'])
           data-testid="task-link-{{ $task->id }}">{{ $task->title }}</a>
        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
            @if ($showProject && $task->project)
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full {{ $task->project->dotClass() }}"></span>{{ $task->project->name }}</span>
            @endif
            @if ($task->due_date)
                <span @class(['font-medium text-rose-600' => $task->isOverdue()]) data-testid="task-due-{{ $task->id }}">
                    {{ $task->isOverdue() ? 'Overdue · ' : 'Due ' }}{{ $task->due_date->format('M j, Y') }}
                </span>
            @endif
        </div>
    </div>

    <div class="hidden shrink-0 items-center gap-2 sm:flex">
        <span class="badge {{ $task->priority->badgeClasses() }}">{{ $task->priority->label() }}</span>
        <span class="badge {{ $task->status->badgeClasses() }}" data-testid="task-status-{{ $task->id }}">{{ $task->status->label() }}</span>
    </div>
</li>
