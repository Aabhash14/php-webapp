@if (session('success'))
    <div class="mb-6 flex items-start justify-between gap-4 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800 ring-1 ring-emerald-200" role="status" data-flash data-testid="flash-success">
        <p>{{ session('success') }}</p>
        <button type="button" class="font-medium text-emerald-800 hover:text-emerald-950" data-dismiss aria-label="Dismiss">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-start justify-between gap-4 rounded-lg bg-rose-50 p-4 text-sm text-rose-800 ring-1 ring-rose-200" role="alert" data-flash data-testid="flash-error">
        <p>{{ session('error') }}</p>
        <button type="button" class="font-medium text-rose-800 hover:text-rose-950" data-dismiss aria-label="Dismiss">&times;</button>
    </div>
@endif
