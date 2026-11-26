<x-layouts.app title="Tasks">
    <x-page-header title="Tasks" description="Everything you need to get done.">
        <x-slot:actions>
            <a href="{{ route('tasks.create') }}" class="btn-primary" data-testid="new-task-button">New task</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" action="{{ route('tasks.index') }}" class="card mb-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6" role="search" data-testid="task-filters">
        <div class="lg:col-span-2">
            <label for="search" class="sr-only">Search tasks</label>
            <input type="search" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search tasks…" class="field" data-testid="search-input">
        </div>
        <div>
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="field" data-autosubmit data-testid="filter-status">
                <option value="">All statuses</option>
                @foreach (\App\Enums\TaskStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="priority" class="sr-only">Priority</label>
            <select id="priority" name="priority" class="field" data-autosubmit data-testid="filter-priority">
                <option value="">All priorities</option>
                @foreach (\App\Enums\TaskPriority::cases() as $priority)
                    <option value="{{ $priority->value }}" @selected(($filters['priority'] ?? '') === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="project" class="sr-only">Project</label>
            <select id="project" name="project" class="field" data-autosubmit data-testid="filter-project">
                <option value="">All projects</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected((string) ($filters['project'] ?? '') === (string) $project->id)>{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sort" class="sr-only">Sort by</label>
            <select id="sort" name="sort" class="field" data-autosubmit data-testid="sort-select">
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'due_date' => 'Due date', 'priority' => 'Priority', 'title' => 'Title (A–Z)'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'newest') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center justify-between gap-3 sm:col-span-2 lg:col-span-6">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" id="overdue" name="overdue" value="1" class="size-4 rounded border-slate-300 text-indigo-600" data-autosubmit @checked(! empty($filters['overdue']))>
                Only overdue
            </label>
            <div class="flex gap-2">
                <a href="{{ route('tasks.index') }}" class="btn-ghost" data-testid="clear-filters">Clear</a>
                <button type="submit" class="btn-secondary" data-testid="search-button">Search</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 text-sm text-slate-600 sm:px-6">
            <span data-testid="results-count">{{ $tasks->total() }} {{ Str::plural('task', $tasks->total()) }}</span>
        </div>

        @if ($tasks->isEmpty())
            <div class="px-6 py-16 text-center" data-testid="tasks-empty">
                <p class="text-sm font-medium text-slate-900">No tasks found</p>
                <p class="mt-1 text-sm text-slate-500">
                    @if (array_filter($filters))
                        Try changing or clearing your filters.
                    @else
                        Create your first task to get started.
                    @endif
                </p>
            </div>
        @else
            <ul class="divide-y divide-slate-100" data-testid="task-list">
                @foreach ($tasks as $task)
                    <x-task-row :task="$task" />
                @endforeach
            </ul>
        @endif
    </div>

    @if ($tasks->hasPages())
        <div class="mt-6" data-testid="pagination">{{ $tasks->links('partials.pagination') }}</div>
    @endif
</x-layouts.app>
