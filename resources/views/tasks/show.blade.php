<x-layouts.app :title="$task->title">
    <div class="mx-auto max-w-3xl">
        <nav class="mb-4 text-sm" aria-label="Breadcrumb">
            <a href="{{ route('tasks.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500" data-testid="back-to-tasks">&larr; All tasks</a>
        </nav>

        <article class="card p-6 sm:p-8" data-testid="task-detail">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 @class(['text-2xl font-bold tracking-tight', 'text-slate-400 line-through' => $task->status->value === 'done', 'text-slate-900' => $task->status->value !== 'done']) data-testid="task-title">{{ $task->title }}</h1>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="badge {{ $task->status->badgeClasses() }}" data-testid="task-status">{{ $task->status->label() }}</span>
                        <span class="badge {{ $task->priority->badgeClasses() }}" data-testid="task-priority">{{ $task->priority->label() }} priority</span>
                        @if ($task->isOverdue())
                            <span class="badge bg-rose-50 text-rose-700 ring-rose-200" data-testid="task-overdue">Overdue</span>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="{{ $task->status->value === 'done' ? 'btn-secondary' : 'btn-primary' }}" data-testid="toggle-task-button">
                        {{ $task->status->value === 'done' ? 'Reopen task' : 'Mark as done' }}
                    </button>
                </form>
            </div>

            <dl class="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-3">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Project</dt>
                    <dd class="mt-1 text-sm text-slate-900" data-testid="task-project">
                        @if ($task->project)
                            <a href="{{ route('projects.show', $task->project) }}" class="inline-flex items-center gap-1.5 hover:text-indigo-600">
                                <span class="size-2 rounded-full {{ $task->project->dotClass() }}"></span>{{ $task->project->name }}
                            </a>
                        @else
                            <span class="text-slate-400">None</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Due date</dt>
                    <dd class="mt-1 text-sm text-slate-900" data-testid="task-due-date">{{ $task->due_date?->format('l, M j, Y') ?? 'No due date' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Created</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $task->created_at->diffForHumans() }}</dd>
                </div>
                @if ($task->completed_at)
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Completed</dt>
                        <dd class="mt-1 text-sm text-slate-900" data-testid="task-completed-at">{{ $task->completed_at->diffForHumans() }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-8 border-t border-slate-100 pt-6">
                <h2 class="text-xs font-medium uppercase tracking-wide text-slate-500">Description</h2>
                <div class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700" data-testid="task-description">{{ $task->description ?: 'No description.' }}</div>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('tasks.edit', $task) }}" class="btn-secondary" data-testid="edit-task-button">Edit</a>
                <x-confirm-delete id="delete-task-dialog" :action="route('tasks.destroy', $task)" title="Delete this task?" testid="delete-task">
                    "{{ $task->title }}" will be permanently deleted. This cannot be undone.
                </x-confirm-delete>
            </div>
        </article>
    </div>
</x-layouts.app>
