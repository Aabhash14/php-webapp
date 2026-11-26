<x-layouts.app title="Users · Admin">
    <x-page-header title="Users" description="Everyone who has signed up to TaskFlow." />

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 flex gap-3" role="search">
        <label for="search" class="sr-only">Search users</label>
        <input type="search" id="search" name="search" value="{{ $search }}" placeholder="Search by name or email…" class="field max-w-sm" data-testid="user-search-input">
        <button type="submit" class="btn-secondary" data-testid="user-search-button">Search</button>
    </form>

    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm" data-testid="users-table">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Name</th>
                    <th scope="col" class="px-4 py-3">Email</th>
                    <th scope="col" class="px-4 py-3">Role</th>
                    <th scope="col" class="px-4 py-3 text-right">Projects</th>
                    <th scope="col" class="px-4 py-3 text-right">Tasks</th>
                    <th scope="col" class="px-4 py-3">Joined</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $user)
                    <tr data-testid="user-row-{{ $user->id }}">
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @if ($user->is_admin)
                                <span class="badge bg-indigo-50 text-indigo-700 ring-indigo-200" data-testid="user-role-{{ $user->id }}">Admin</span>
                            @else
                                <span class="badge bg-slate-100 text-slate-700 ring-slate-200" data-testid="user-role-{{ $user->id }}">Member</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $user->projects_count }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $user->tasks_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $user->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            @unless ($user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-ghost text-indigo-600" data-testid="toggle-admin-{{ $user->id }}">
                                        {{ $user->is_admin ? 'Remove admin' : 'Make admin' }}
                                    </button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-slate-500" data-testid="users-empty">No users match your search.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="mt-6">{{ $users->links('partials.pagination') }}</div>
    @endif
</x-layouts.app>
