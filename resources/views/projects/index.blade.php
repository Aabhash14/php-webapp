<x-layouts.app title="Projects">
    <x-page-header title="Projects" description="Group your tasks by what they belong to.">
        <x-slot:actions>
            <a href="{{ route('projects.create') }}" class="btn-primary" data-testid="new-project-button">New project</a>
        </x-slot:actions>
    </x-page-header>

    @if ($projects->isEmpty())
        <div class="card px-6 py-16 text-center" data-testid="projects-empty">
            <p class="text-sm font-medium text-slate-900">No projects yet</p>
            <p class="mt-1 text-sm text-slate-500">Projects help you keep related tasks together.</p>
            <a href="{{ route('projects.create') }}" class="btn-primary mt-6">Create a project</a>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-testid="project-list">
            @foreach ($projects as $project)
                @php($percent = $project->tasks_count ? (int) round($project->done_tasks_count / $project->tasks_count * 100) : 0)
                <a href="{{ route('projects.show', $project) }}" class="card block p-5 transition hover:ring-indigo-300" data-testid="project-card-{{ $project->id }}">
                    <div class="flex items-center gap-2">
                        <span class="size-3 rounded-full {{ $project->dotClass() }}"></span>
                        <h2 class="truncate font-semibold text-slate-900">{{ $project->name }}</h2>
                    </div>
                    <p class="mt-2 line-clamp-2 min-h-10 text-sm text-slate-600">{{ $project->description ?: 'No description' }}</p>
                    <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                        <span data-testid="project-task-count-{{ $project->id }}">{{ $project->done_tasks_count }}/{{ $project->tasks_count }} done</span>
                        <span>{{ $percent }}%</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full {{ $project->dotClass() }}" style="width: {{ $percent }}%"></div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</x-layouts.app>
