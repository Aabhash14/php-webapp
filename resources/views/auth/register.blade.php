<x-layouts.guest title="Create account" heading="Create your account" subheading="Start organising your work in under a minute.">
    <form method="POST" action="{{ route('register') }}" class="space-y-5" data-testid="register-form" novalidate>
        @csrf

        <x-input name="name" label="Full name" autocomplete="name" autofocus required />
        <x-input name="email" type="email" label="Email address" autocomplete="email" required />
        <x-input name="password" type="password" label="Password" autocomplete="new-password" hint="At least 8 characters, including a letter and a number." required />
        <x-input name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />

        <div>
            <label class="flex items-start gap-2 text-sm text-slate-700">
                <input type="checkbox" id="terms" name="terms" value="1" class="mt-0.5 size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600" @checked(old('terms'))>
                <span>I agree to the <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">terms of service</a>.</span>
            </label>
            @error('terms')
                <p class="mt-1.5 text-sm text-rose-600" data-testid="error-terms">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full" data-testid="register-button">Create account</button>
    </form>

    <x-slot:footer>
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-500" data-testid="login-link">Sign in</a>
    </x-slot:footer>
</x-layouts.guest>
