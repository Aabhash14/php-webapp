<x-layouts.guest title="Forgot password" heading="Reset your password" subheading="Enter your email and we'll send you a link to choose a new password.">
    @if (session('reset_link'))
        <div class="mb-5 rounded-lg bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200" data-testid="demo-reset-link-box">
            <p class="font-semibold">Demo mode</p>
            <p class="mt-1">Email is not sent in demo mode. Use this link to continue:</p>
            <a href="{{ session('reset_link') }}" class="mt-2 inline-block break-all font-medium text-amber-900 underline" data-testid="demo-reset-link">Open password reset page</a>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" data-testid="forgot-password-form" novalidate>
        @csrf
        <x-input name="email" type="email" label="Email address" autocomplete="email" autofocus required />
        <button type="submit" class="btn-primary w-full" data-testid="send-reset-link-button">Email reset link</button>
    </form>

    <x-slot:footer>
        Remembered it?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-500" data-testid="login-link">Back to sign in</a>
    </x-slot:footer>
</x-layouts.guest>
