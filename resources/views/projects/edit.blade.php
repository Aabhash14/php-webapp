<x-layouts.app title="Edit project">
    <div class="mx-auto max-w-2xl">
        <x-page-header title="Edit project" />
        <form method="POST" action="{{ route('projects.update', $project) }}" class="card p-6" data-testid="project-form" novalidate>
            @method('PUT')
            @include('projects._form')
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('projects.show', $project) }}" class="btn-secondary" data-testid="cancel-button">Cancel</a>
                <button type="submit" class="btn-primary" data-testid="save-project-button">Save changes</button>
            </div>
        </form>
    </div>
</x-layouts.app>
