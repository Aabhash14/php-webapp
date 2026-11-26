<x-layouts.app title="New project">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="New project" />
        <form method="POST" action="{{ route('projects.store') }}" class="card p-6" data-testid="project-form" novalidate>
            @include('projects._form')
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('projects.index') }}" class="btn-secondary" data-testid="cancel-button">Cancel</a>
                <button type="submit" class="btn-primary" data-testid="save-project-button">Create project</button>
            </div>
        </form>
    </div>
</x-layouts.app>
