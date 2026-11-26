<x-layouts.app title="New task">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="New task" />
        <form method="POST" action="{{ route('tasks.store') }}" class="card p-6" data-testid="task-form" novalidate>
            @include('tasks._form')
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('tasks.index') }}" class="btn-secondary" data-testid="cancel-button">Cancel</a>
                <button type="submit" class="btn-primary" data-testid="save-task-button">Create task</button>
            </div>
        </form>
    </div>
</x-layouts.app>
