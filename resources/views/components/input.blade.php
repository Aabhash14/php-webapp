@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'bag' => 'default',
    'hint' => null,
    'id' => null,
])

@php
    $id = $id ?? $name;
    $error = $errors->getBag($bag)->first($name);
    $isPassword = $type === 'password';
@endphp

<div>
    <label for="{{ $id }}" class="label">{{ $label }}</label>
    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @unless ($isPassword) value="{{ old($name, $value) }}" @endunless
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->class(['field', 'field-error' => $error, 'pr-16' => $isPassword]) }}
        >
        @if ($isPassword)
            <button type="button" class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-slate-800" data-password-toggle="{{ $id }}" aria-pressed="false" aria-label="Toggle password visibility" data-testid="{{ $id }}-toggle">Show</button>
        @endif
    </div>
    @if ($hint && ! $error)
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-rose-600" data-testid="error-{{ $id }}">{{ $error }}</p>
    @endif
</div>
