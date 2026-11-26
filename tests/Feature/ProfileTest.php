<?php

use App\Models\Task;
use Illuminate\Support\Facades\Hash;

it('updates the profile', function () {
    $user = user();

    $this->actingAs($user)
        ->patch('/profile', ['name' => 'New Name', 'email' => 'new@example.com'])
        ->assertRedirect('/profile')
        ->assertSessionHas('success', 'Profile updated.');

    expect($user->fresh())
        ->name->toBe('New Name')
        ->email->toBe('new@example.com');
});

it('does not allow taking another user\'s email', function () {
    user(['email' => 'other@example.com']);

    $this->actingAs(user())
        ->patch('/profile', ['name' => 'Me', 'email' => 'other@example.com'])
        ->assertSessionHasErrors('email');
});

it('changes the password', function () {
    $user = user();

    $this->actingAs($user)->put('/profile/password', [
        'current_password' => 'password',
        'password' => 'brandnew123',
        'password_confirmation' => 'brandnew123',
    ])->assertSessionHasNoErrors();

    expect(Hash::check('brandnew123', $user->fresh()->password))->toBeTrue();
});

it('requires the correct current password', function () {
    $this->actingAs(user())->put('/profile/password', [
        'current_password' => 'wrong',
        'password' => 'brandnew123',
        'password_confirmation' => 'brandnew123',
    ])->assertSessionHasErrorsIn('updatePassword', 'current_password');
});

it('deletes the account and its data', function () {
    $user = user();
    Task::factory()->for($user)->create();

    $this->actingAs($user)
        ->delete('/profile', ['password' => 'password'])
        ->assertRedirect('/');

    $this->assertGuest();
    expect($user->fresh())->toBeNull()
        ->and(Task::count())->toBe(0);
});

it('requires the password to delete the account', function () {
    $user = user();

    $this->actingAs($user)
        ->delete('/profile', ['password' => 'wrong'])
        ->assertSessionHasErrorsIn('deleteAccount', 'password');

    expect($user->fresh())->not->toBeNull();
});
