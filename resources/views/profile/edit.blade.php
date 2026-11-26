<x-layouts.app title="Profile settings">
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header title="Profile settings" description="Manage your account details and security." />

        <section class="card p-6" data-testid="profile-section">
            <h2 class="text-base font-semibold text-slate-900">Profile information</h2>
            <p class="mt-1 text-sm text-slate-600">Update your name and email address.</p>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5" data-testid="profile-form" novalidate>
                @csrf
                @method('PATCH')
                <x-input name="name" label="Full name" :value="$user->name" autocomplete="name" required />
                <x-input name="email" type="email" label="Email address" :value="$user->email" autocomplete="email" required />
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary" data-testid="save-profile-button">Save profile</button>
                </div>
            </form>
        </section>

        <section class="card p-6" data-testid="password-section">
            <h2 class="text-base font-semibold text-slate-900">Change password</h2>
            <p class="mt-1 text-sm text-slate-600">Use a long, unique password to keep your account secure.</p>
            <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-5" data-testid="password-form" novalidate>
                @csrf
                @method('PUT')
                <x-input name="current_password" type="password" label="Current password" bag="updatePassword" autocomplete="current-password" required />
                <x-input name="password" id="new_password" type="password" label="New password" bag="updatePassword" autocomplete="new-password" hint="At least 8 characters, including a letter and a number." required />
                <x-input name="password_confirmation" id="new_password_confirmation" type="password" label="Confirm new password" bag="updatePassword" autocomplete="new-password" required />
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary" data-testid="change-password-button">Change password</button>
                </div>
            </form>
        </section>

        <section class="card p-6 ring-rose-200" data-testid="danger-section">
            <h2 class="text-base font-semibold text-rose-700">Delete account</h2>
            <p class="mt-1 text-sm text-slate-600">This permanently deletes your account, projects and tasks.</p>

            @if ($errors->deleteAccount->any())
                <p class="mt-4 text-sm text-rose-600" data-testid="error-delete-account">{{ $errors->deleteAccount->first('password') }}</p>
            @endif

            <div class="mt-6">
                <button type="button" class="btn-danger" data-dialog-open="delete-account-dialog" data-testid="delete-account-button">Delete account</button>
            </div>

            <dialog id="delete-account-dialog" class="m-auto w-full max-w-md rounded-xl p-0 shadow-xl" data-testid="delete-account-dialog">
                <form method="POST" action="{{ route('profile.destroy') }}" class="p-6" novalidate>
                    @csrf
                    @method('DELETE')
                    <h2 class="text-lg font-semibold text-slate-900">Delete your account?</h2>
                    <p class="mt-2 text-sm text-slate-600">Enter your password to confirm. This cannot be undone.</p>
                    <div class="mt-4">
                        <x-input name="password" id="delete_password" type="password" label="Password" bag="deleteAccount" autocomplete="current-password" />
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" class="btn-secondary" data-dialog-close data-testid="delete-account-cancel">Cancel</button>
                        <button type="submit" class="btn-danger" data-testid="delete-account-confirm">Delete my account</button>
                    </div>
                </form>
            </dialog>
        </section>
    </div>
</x-layouts.app>
