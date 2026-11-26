<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| Feature tests hit the app over HTTP; Browser tests drive a real Chromium
| instance (via Playwright) against an in-process server. Both share the
| same in-memory SQLite database, refreshed for every test.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature', 'Browser');

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

/**
 * Create a user with a known password ("password").
 *
 * @param  array<string, mixed>  $attributes
 */
function user(array $attributes = []): User
{
    return User::factory()->create($attributes);
}

/**
 * Open the login page in the browser and sign in as the given user.
 */
function browserLogin(User $user, string $password = 'password')
{
    return visit('/login')
        ->type('email', $user->email)
        ->type('password', $password)
        ->press('@login-button')
        ->assertPathIs('/dashboard');
}
