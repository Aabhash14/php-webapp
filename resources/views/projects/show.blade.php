<x-layouts.app :title="$project->name">
    <nav class="mb-4 text-sm" aria-label="Breadcrumb">
        <a href="{{ route('projects.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500" data-testid="back-to-projects">&larr; All projects</a>
    </nav>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="flex items-center gap-3">
                <span class="size-4 rounded-full {{ $project->dotClass() }}"></span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900" data-testid="project-name">{{ $project->name }}</h1>
            </div>
            <p class="mt-2 max-w-2xl text-sm text-slate-600" data-testid="project-description">{{ $project->description ?: 'No description.' }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('tasks.create', ['project' => $project->id]) }}" class="btn-primary" data-testid="add-task-to-project">Add task</a>
            <a href="{{ route('projects.edit', $project) }}" class="btn-secondary" data-testid="edit-project-button">Edit</a>
            <x-confirm-delete id="delete-project-dialog" :action="route('projects.destroy', $project)" title="Delete this project?" testid="delete-project">
                "{{ $project->name }}" will be deleted. Its {{ $tasks->count() }} {{ Str::plural('task', $tasks->count()) }} will be kept but no longer belong to a project.
            </x-confirm-delete>
        </div>
    </div>

    <div class="card">
        @if ($tasks->isEmpty())
            <div class="px-6 py-16 text-center" data-testid="project-tasks-empty">
                <p class="text-sm font-medium text-slate-900">No tasks in this project</p>
                <p class="mt-1 text-sm text-slate-500">Add a task to start tracking progress.</p>
            </div>
        @else
            <ul class="divide-y divide-slate-100" data-testid="project-task-list">
                @foreach ($tasks as $task)
                    <x-task-row :task="$task" :show-project="false" />
                @endforeach
            </ul>
        @endif
    </div>
</x-layouts.app>
