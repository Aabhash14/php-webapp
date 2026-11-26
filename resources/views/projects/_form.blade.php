@csrf

<div class="space-y-5">
    <x-input name="name" label="Project name" :value="$project->name" maxlength="80" required autofocus />

    <div>
        <label for="description" class="label">Description <span class="font-normal text-slate-400">(optional)</span></label>
        <textarea id="description" name="description" rows="3" maxlength="1000" data-counter="description-counter"
            @class(['field', 'field-error' => $errors->has('description')])>{{ old('description', $project->description) }}</textarea>
        <div class="mt-1.5 flex justify-between text-xs">
            @error('description')
                <p class="text-sm text-rose-600" data-testid="error-description">{{ $message }}</p>
            @else
                <span></span>
            @enderror
            <span id="description-counter" class="text-slate-400"></span>
        </div>
    </div>

    <fieldset>
        <legend class="label">Colour</legend>
        <div class="flex flex-wrap gap-3">
            @foreach (\App\Models\Project::COLORS as $color)
                @php($dot = (new \App\Models\Project(['color' => $color]))->dotClass())
                <label class="cursor-pointer">
                    <input type="radio" name="color" value="{{ $color }}" class="peer sr-only" id="color-{{ $color }}" data-testid="color-{{ $color }}" @checked(old('color', $project->color) === $color)>
                    <span data-testid="color-option-{{ $color }}" class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm capitalize text-slate-700 ring-1 ring-slate-300 peer-checked:ring-2 peer-checked:ring-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-600">
                        <span class="size-3 rounded-full {{ $dot }}"></span>{{ $color }}
                    </span>
                </label>
            @endforeach
        </div>
        @error('color') <p class="mt-1.5 text-sm text-rose-600" data-testid="error-color">{{ $message }}</p> @enderror
    </fieldset>
</div>
