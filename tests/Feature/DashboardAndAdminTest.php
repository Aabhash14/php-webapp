<?php

use App\Models\Task;

it('shows task statistics on the dashboard', function () {
    $user = user();
    Task::factory(2)->for($user)->create();
    Task::factory()->for($user)->done()->create();
    Task::factory()->for($user)->overdue()->create();

    $this->actingAs($user)->get('/dashboard')
        ->assertOk()
        ->assertSeeInOrder(['Total tasks', '4'])
        ->assertSee('25%');
});

it('shows the empty state for new users', function () {
    $this->actingAs(user())->get('/dashboard')->assertSee('No tasks yet');
});

it('lets admins see the user list', function () {
    $admin = user(['is_admin' => true]);
    user(['name' => 'Regular Rita']);

    $this->actingAs($admin)->get('/admin/users')
        ->assertOk()
        ->assertSee('Regular Rita');
});

it('forbids non-admins from the admin area', function () {
    $this->actingAs(user())->get('/admin/users')->assertForbidden();
});

it('lets admins promote other users', function () {
    $admin = user(['is_admin' => true]);
    $member = user();

    $this->actingAs($admin)->patch("/admin/users/{$member->id}/admin");

    expect($member->fresh()->is_admin)->toBeTrue();
});

it('stops admins from demoting themselves', function () {
    $admin = user(['is_admin' => true]);

    $this->actingAs($admin)
        ->patch("/admin/users/{$admin->id}/admin")
        ->assertSessionHas('error');

    expect($admin->fresh()->is_admin)->toBeTrue();
});
