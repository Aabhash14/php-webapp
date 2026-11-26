<x-layouts.guest title="Sign in" heading="Sign in to your account" subheading="Welcome back! Enter your details below.">
    <form method="POST" action="{{ route('login') }}" class="space-y-5" data-testid="login-form" novalidate>
        @csrf

        <x-input name="email" type="email" label="Email address" autocomplete="email" autofocus required />
        <x-input name="password" type="password" label="Password" autocomplete="current-password" required />

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" id="remember" name="remember" class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600" @checked(old('remember'))>
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500" data-testid="forgot-password-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn-primary w-full" data-testid="login-button">Sign in</button>
    </form>

    <x-slot:footer>
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500" data-testid="register-link">Create one</a>
    </x-slot:footer>
</x-layouts.guest>
