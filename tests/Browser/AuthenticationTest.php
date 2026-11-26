<?php

use App\Models\User;

it('loads the landing page without errors', function () {
    visit('/')
        ->assertSee('Get your tasks out of your head')
        ->assertNoJavaScriptErrors()
        ->assertNoConsoleLogs();
});

it('registers a new account through the form', function () {
    visit('/')
        ->click('@nav-register')
        ->assertPathIs('/register')
        ->type('name', 'Browser Tester')
        ->type('email', 'browser@example.com')
        ->type('password', 'secret123')
        ->type('password_confirmation', 'secret123')
        ->check('terms')
        ->press('@register-button')
        ->assertPathIs('/dashboard')
        ->assertSee('Welcome to TaskFlow, Browser Tester!')
        ->assertSee('No tasks yet');

    expect(User::where('email', 'browser@example.com')->exists())->toBeTrue();
});

it('shows validation errors on the register form', function () {
    visit('/register')
        ->type('name', 'X')
        ->type('email', 'not-an-email')
        ->type('password', 'short')
        ->type('password_confirmation', 'nope')
        ->press('@register-button')
        ->assertPathIs('/register')
        ->assertVisible('@error-email')
        ->assertVisible('@error-password')
        ->assertSee('You must accept the terms of service.')
        ->assertValue('name', 'X');
});

it('signs in and out', function () {
    $user = user(['name' => 'Sam Signin']);

    browserLogin($user)
        ->assertSee('Hello, Sam Signin')
        ->assertSeeIn('@user-name', 'Sam Signin')
        ->click('@user-menu-button')
        ->assertVisible('@user-menu')
        ->click('@logout-button')
        ->assertPathIs('/login')
        ->assertSee('You have been signed out.');
});

it('shows an error for wrong credentials', function () {
    $user = user();

    visit('/login')
        ->type('email', $user->email)
        ->type('password', 'wrong-password')
        ->press('@login-button')
        ->assertPathIs('/login')
        ->assertSeeIn('@error-email', 'These credentials do not match our records.')
        ->assertValue('email', $user->email);
});

it('toggles password visibility', function () {
    visit('/login')
        ->type('password', 'hunter22')
        ->assertAttribute('#password', 'type', 'password')
        ->click('@password-toggle')
        ->assertAttribute('#password', 'type', 'text')
        ->click('@password-toggle')
        ->assertAttribute('#password', 'type', 'password');
});

it('redirects guests to login and back to the intended page', function () {
    $user = user();

    visit('/tasks')
        ->assertPathIs('/login')
        ->type('email', $user->email)
        ->type('password', 'password')
        ->press('@login-button')
        ->assertPathIs('/tasks');
});

it('resets a forgotten password using the demo link', function () {
    $user = user(['email' => 'forgetful@example.com']);

    visit('/login')
        ->click('@forgot-password-link')
        ->assertPathIs('/forgot-password')
        ->type('email', 'forgetful@example.com')
        ->press('@send-reset-link-button')
        ->assertSee('If an account exists for that email')
        ->click('@demo-reset-link')
        ->assertPathBeginsWith('/reset-password/')
        ->assertValue('email', 'forgetful@example.com')
        ->type('password', 'fresh-pass1')
        ->type('password_confirmation', 'fresh-pass1')
        ->press('@reset-password-button')
        ->assertPathIs('/login')
        ->assertSee('Your password has been reset')
        ->type('email', 'forgetful@example.com')
        ->type('password', 'fresh-pass1')
        ->press('@login-button')
        ->assertPathIs('/dashboard');
});
