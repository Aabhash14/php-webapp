<?php

use App\Http\Controllers\Auth\LoginController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('registration', function () {
    it('shows the registration page', function () {
        $this->get('/register')->assertOk()->assertSee('Create your account');
    });

    it('registers a new user and logs them in', function () {
        $this->post('/register', [
            'name' => 'Jane Tester',
            'email' => 'jane@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        expect(User::where('email', 'jane@example.com')->exists())->toBeTrue();
    });

    it('validates registration input', function (array $data, string $field) {
        $this->post('/register', array_merge([
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
        ], $data))->assertSessionHasErrors($field);

        $this->assertGuest();
    })->with([
        'missing name' => [['name' => ''], 'name'],
        'invalid email' => [['email' => 'not-an-email'], 'email'],
        'short password' => [['password' => 'abc1', 'password_confirmation' => 'abc1'], 'password'],
        'password without number' => [['password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh'], 'password'],
        'mismatched confirmation' => [['password_confirmation' => 'different1'], 'password'],
        'terms not accepted' => [['terms' => null], 'terms'],
    ]);

    it('rejects a duplicate email', function () {
        user(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => 'Jane',
            'email' => 'taken@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
        ])->assertSessionHasErrors('email');
    });
});

describe('login', function () {
    it('logs in with valid credentials', function () {
        $user = user();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        expect($user->fresh()->last_login_at)->not->toBeNull();
    });

    it('rejects an invalid password', function () {
        $user = user();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

        $this->assertGuest();
    });

    it('locks out after too many failed attempts', function () {
        $user = user();

        foreach (range(1, LoginController::MAX_ATTEMPTS) as $i) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        expect(session('errors')->first('email'))->toContain('Too many login attempts');
    });

    it('logs out', function () {
        $this->actingAs(user())->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    });

    it('redirects guests away from protected pages', function (string $url) {
        $this->get($url)->assertRedirect('/login');
    })->with(['/dashboard', '/tasks', '/projects', '/profile', '/admin/users']);

    it('redirects signed-in users away from guest pages', function (string $url) {
        $this->actingAs(user())->get($url)->assertRedirect('/dashboard');
    })->with(['/login', '/register', '/forgot-password']);
});

describe('password reset', function () {
    it('shows a demo reset link and lets the user reset the password', function () {
        $user = user(['email' => 'reset@example.com']);

        $this->post('/forgot-password', ['email' => 'reset@example.com'])
            ->assertSessionHas('reset_link');

        $link = session('reset_link');
        preg_match('#/reset-password/([^?]+)#', $link, $matches);

        $this->post('/reset-password', [
            'token' => $matches[1],
            'email' => 'reset@example.com',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect('/login');

        expect(Hash::check('newpass123', $user->fresh()->password))->toBeTrue();
    });

    it('does not reveal whether an email exists', function () {
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])
            ->assertSessionHas('success', 'If an account exists for that email, a password reset link has been sent.');

        expect(session('reset_link'))->toBeNull();
    });

    it('rejects an invalid token', function () {
        $user = user();

        $this->post('/reset-password', [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('email');
    });
});
