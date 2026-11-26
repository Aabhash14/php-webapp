<x-layouts.guest title="Choose a new password" heading="Choose a new password">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5" data-testid="reset-password-form" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-input name="email" type="email" label="Email address" :value="$email" autocomplete="email" required />
        <x-input name="password" type="password" label="New password" autocomplete="new-password" hint="At least 8 characters, including a letter and a number." autofocus required />
        <x-input name="password_confirmation" type="password" label="Confirm new password" autocomplete="new-password" required />

        <button type="submit" class="btn-primary w-full" data-testid="reset-password-button">Reset password</button>
    </form>
</x-layouts.guest>
