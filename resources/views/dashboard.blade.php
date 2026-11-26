<x-layouts.app title="Dashboard">
    <x-page-header :title="'Hello, '.auth()->user()->name" description="Here's what's on your plate today.">
        <x-slot:actions>
            <a href="{{ route('tasks.create') }}" class="btn-primary" data-testid="new-task-button">New task</a>
        </x-slot:actions>
    </x-page-header>

    <dl class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ([
            ['label' => 'Total tasks', 'value' => $stats['total'], 'key' => 'total', 'href' => route('tasks.index')],
            ['label' => 'To do', 'value' => $stats['todo'], 'key' => 'todo', 'href' => route('tasks.index', ['status' => 'todo'])],
            ['label' => 'In progress', 'value' => $stats['in_progress'], 'key' => 'in-progress', 'href' => route('tasks.index', ['status' => 'in_progress'])],
            ['label' => 'Done', 'value' => $stats['done'], 'key' => 'done', 'href' => route('tasks.index', ['status' => 'done'])],
            ['label' => 'Overdue', 'value' => $stats['overdue'], 'key' => 'overdue', 'href' => route('tasks.index', ['overdue' => 1])],
        ] as $stat)
            <a href="{{ $stat['href'] }}" class="card block p-5 transition hover:ring-indigo-300" data-testid="stat-{{ $stat['key'] }}">
                <dt class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</dt>
                <dd @class(['mt-2 text-3xl font-bold tracking-tight', 'text-rose-600' => $stat['key'] === 'overdue' && $stat['value'] > 0, 'text-slate-900' => ! ($stat['key'] === 'overdue' && $stat['value'] > 0)]) data-testid="stat-{{ $stat['key'] }}-value">{{ $stat['value'] }}</dd>
            </a>
        @endforeach
    </dl>

    <div class="card mt-6 p-5" data-testid="completion-card">
        <div class="flex items-center justify-between text-sm">
            <span class="font-medium text-slate-700">Overall completion</span>
            <span class="font-semibold text-slate-900" data-testid="completion-percent">{{ $stats['completion'] }}%</span>
        </div>
        <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $stats['completion'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Overall completion">
            <div class="h-full rounded-full bg-indigo-600" style="width: {{ $stats['completion'] }}%"></div>
        </div>
        <p class="mt-2 text-xs text-slate-500">{{ $stats['done'] }} of {{ $stats['total'] }} tasks done across {{ $stats['projects'] }} {{ Str::plural('project', $stats['projects']) }}.</p>
    </div>

    @if ($stats['total'] === 0)
        <div class="card mt-6 p-10 text-center" data-testid="dashboard-empty">
            <h2 class="text-lg font-semibold text-slate-900">No tasks yet</h2>
            <p class="mt-2 text-sm text-slate-600">Create your first task to get started.</p>
            <a href="{{ route('tasks.create') }}" class="btn-primary mt-6">Create a task</a>
        </div>
    @else
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="card" data-testid="overdue-section">
                <h2 class="border-b border-slate-100 px-4 py-3 text-sm font-semibold text-slate-900 sm:px-6">Overdue</h2>
                @if ($overdueTasks->isEmpty())
                    <p class="px-6 py-8 text-center text-sm text-slate-500">Nothing overdue. Nice work!</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($overdueTasks as $task)
                            <x-task-row :task="$task" />
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="card" data-testid="upcoming-section">
                <h2 class="border-b border-slate-100 px-4 py-3 text-sm font-semibold text-slate-900 sm:px-6">Coming up</h2>
                @if ($upcomingTasks->isEmpty())
                    <p class="px-6 py-8 text-center text-sm text-slate-500">No upcoming deadlines.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($upcomingTasks as $task)
                            <x-task-row :task="$task" />
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="card lg:col-span-2" data-testid="recent-section">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 sm:px-6">
                    <h2 class="text-sm font-semibold text-slate-900">Recently added</h2>
                    <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentTasks as $task)
                        <x-task-row :task="$task" />
                    @endforeach
                </ul>
            </section>
        </div>
    @endif
</x-layouts.app>
