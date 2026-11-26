<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

it('creates a project and adds a task to it', function () {
    $user = user();

    browserLogin($user)
        ->click('@nav-projects')
        ->assertVisible('@projects-empty')
        ->click('@new-project-button')
        ->type('name', 'Garden')
        ->type('description', 'Spring planting')
        ->click('@color-option-emerald')
        ->press('@save-project-button')
        ->assertSee('Project created.')
        ->assertSeeIn('@project-name', 'Garden')
        ->assertVisible('@project-tasks-empty')
        ->click('@add-task-to-project')
        ->assertSelected('project_id', (string) Project::firstWhere('name', 'Garden')->id)
        ->type('title', 'Plant tomatoes')
        ->press('@save-task-button')
        ->assertSeeIn('@task-project', 'Garden');

    expect(Project::firstWhere('name', 'Garden'))
        ->color->toBe('emerald')
        ->tasks->toHaveCount(1);
});

it('shows a duplicate project name error', function () {
    $user = user();
    Project::factory()->for($user)->create(['name' => 'Garden']);

    browserLogin($user)
        ->navigate('/projects/create')
        ->type('name', 'Garden')
        ->press('@save-project-button')
        ->assertSeeIn('@error-name', 'You already have a project with this name.');
});

it('deletes a project but keeps its tasks', function () {
    $user = user();
    $project = Project::factory()->for($user)->create(['name' => 'Temporary']);
    $task = Task::factory()->for($user)->create(['project_id' => $project->id]);

    browserLogin($user)
        ->navigate("/projects/{$project->id}")
        ->click('@delete-project-button')
        ->click('@delete-project-confirm')
        ->assertPathIs('/projects')
        ->assertSee('Project deleted.');

    expect($task->fresh())->not->toBeNull()->project_id->toBeNull();
});

it('updates the profile and changes the password', function () {
    $user = user(['name' => 'Old Name']);

    browserLogin($user)
        ->click('@user-menu-button')
        ->click('@nav-profile')
        ->assertPathIs('/profile')
        ->clear('name')
        ->type('name', 'New Name')
        ->press('@save-profile-button')
        ->assertSee('Profile updated.')
        ->assertSeeIn('@user-name', 'New Name')
        ->type('current_password', 'wrong-one')
        ->type('#new_password', 'another123')
        ->type('#new_password_confirmation', 'another123')
        ->press('@change-password-button')
        ->assertSeeIn('@error-current_password', 'password is incorrect')
        ->type('current_password', 'password')
        ->type('#new_password', 'another123')
        ->type('#new_password_confirmation', 'another123')
        ->press('@change-password-button')
        ->assertSee('Password changed.');
});

it('deletes the account after confirming the password', function () {
    $user = user();

    browserLogin($user)
        ->navigate('/profile')
        ->click('@delete-account-button')
        ->assertVisible('@delete-account-dialog')
        ->type('#delete_password', 'password')
        ->click('@delete-account-confirm')
        ->assertPathIs('/')
        ->assertSee('Your account has been deleted.');

    expect(User::find($user->id))->toBeNull();
});

it('shows dashboard statistics', function () {
    $user = user();
    Task::factory(3)->for($user)->create();
    Task::factory()->for($user)->done()->create();
    Task::factory()->for($user)->overdue()->create(['title' => 'Late homework']);

    browserLogin($user)
        ->assertSeeIn('@stat-total-value', '5')
        ->assertSeeIn('@stat-done-value', '1')
        ->assertSeeIn('@stat-overdue-value', '1')
        ->assertSeeIn('@completion-percent', '20%')
        ->assertSeeIn('@overdue-section', 'Late homework')
        ->click('@stat-overdue')
        ->assertQueryStringHas('overdue', '1')
        ->assertSeeIn('@results-count', '1 task');
});

it('restricts the admin area to admins', function () {
    browserLogin(user())
        ->assertNotPresent('@nav-admin')
        ->navigate('/admin/users')
        ->assertSeeIn('@error-code', '403');
});

it('lets an admin promote a member', function () {
    $admin = user(['is_admin' => true, 'name' => 'Ada Admin']);
    $member = user(['name' => 'Molly Member']);

    browserLogin($admin)
        ->click('@nav-admin')
        ->assertSeeIn('@users-table', 'Molly Member')
        ->assertSeeIn("@user-role-{$member->id}", 'Member')
        ->assertNotPresent("@toggle-admin-{$admin->id}")
        ->click("@toggle-admin-{$member->id}")
        ->assertSee('Molly Member is now an admin.')
        ->assertSeeIn("@user-role-{$member->id}", 'Admin');
});

it('shows the mobile menu on small screens', function () {
    $user = user();

    visit('/login')->on()->mobile()
        ->type('email', $user->email)
        ->type('password', 'password')
        ->press('@login-button')
        ->assertPathIs('/dashboard')
        ->click('@mobile-menu-button')
        ->assertVisible('@mobile-menu')
        ->assertNoJavaScriptErrors();
});
