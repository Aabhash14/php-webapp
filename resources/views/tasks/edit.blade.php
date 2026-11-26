<x-layouts.app title="Edit task">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Edit task" />
        <form method="POST" action="{{ route('tasks.update', $task) }}" class="card p-6" data-testid="task-form" novalidate>
            @method('PUT')
            @include('tasks._form')
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('tasks.show', $task) }}" class="btn-secondary" data-testid="cancel-button">Cancel</a>
                <button type="submit" class="btn-primary" data-testid="save-task-button">Save changes</button>
            </div>
        </form>
    </div>
</x-layouts.app>
