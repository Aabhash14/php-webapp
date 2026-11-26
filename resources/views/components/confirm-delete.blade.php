@props(['id', 'action', 'title' => 'Are you sure?', 'button' => 'Delete', 'testid' => 'delete'])

<button type="button" class="btn-danger" data-dialog-open="{{ $id }}" data-testid="{{ $testid }}-button">{{ $button }}</button>

<dialog id="{{ $id }}" class="m-auto w-full max-w-md rounded-xl p-0 shadow-xl" data-testid="{{ $testid }}-dialog">
    <form method="POST" action="{{ $action }}" class="p-6">
        @csrf
        @method('DELETE')
        <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
        <div class="mt-2 text-sm text-slate-600">{{ $slot }}</div>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" class="btn-secondary" data-dialog-close data-testid="{{ $testid }}-cancel">Cancel</button>
            <button type="submit" class="btn-danger" data-testid="{{ $testid }}-confirm">Yes, delete</button>
        </div>
    </form>
</dialog>
