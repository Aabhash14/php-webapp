@csrf

<div class="space-y-5">
    <x-input name="title" label="Title" :value="$task->title" maxlength="120" required autofocus />

    <div>
        <label for="description" class="label">Description <span class="font-normal text-slate-400">(optional)</span></label>
        <textarea id="description" name="description" rows="4" maxlength="2000" data-counter="description-counter"
            @class(['field', 'field-error' => $errors->has('description')])>{{ old('description', $task->description) }}</textarea>
        <div class="mt-1.5 flex justify-between text-xs">
            @error('description')
                <p class="text-sm text-rose-600" data-testid="error-description">{{ $message }}</p>
            @else
                <span></span>
            @enderror
            <span id="description-counter" class="text-slate-400" data-testid="description-counter"></span>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" @class(['field', 'field-error' => $errors->has('status')])>
                @foreach (\App\Enums\TaskStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $task->status?->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            @error('status') <p class="mt-1.5 text-sm text-rose-600" data-testid="error-status">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="priority" class="label">Priority</label>
            <select id="priority" name="priority" @class(['field', 'field-error' => $errors->has('priority')])>
                @foreach (\App\Enums\TaskPriority::cases() as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority', $task->priority?->value) === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
            @error('priority') <p class="mt-1.5 text-sm text-rose-600" data-testid="error-priority">{{ $message }}</p> @enderror
        </div>

        <x-input name="due_date" type="date" label="Due date" :value="$task->due_date?->format('Y-m-d')" />

        <div>
            <label for="project_id" class="label">Project</label>
            <select id="project_id" name="project_id" @class(['field', 'field-error' => $errors->has('project_id')])>
                <option value="">No project</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected((string) old('project_id', $task->project_id) === (string) $project->id)>{{ $project->name }}</option>
                @endforeach
            </select>
            @error('project_id') <p class="mt-1.5 text-sm text-rose-600" data-testid="error-project_id">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
