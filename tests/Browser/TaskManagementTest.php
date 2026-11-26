<?php

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;

it('creates, views, edits and deletes a task', function () {
    $user = user();
    Project::factory()->for($user)->create(['name' => 'Website']);

    $page = browserLogin($user)
        ->click('@new-task-button')
        ->assertPathIs('/tasks/create')
        ->type('title', 'Ship the release')
        ->type('description', 'Tag, build and deploy.')
        ->select('priority', 'high')
        ->select('project_id', 'Website')
        ->press('@save-task-button')
        ->assertSee('Task created.')
        ->assertSeeIn('@task-title', 'Ship the release')
        ->assertSeeIn('@task-priority', 'High priority')
        ->assertSeeIn('@task-project', 'Website');

    $task = Task::firstWhere('title', 'Ship the release');
    expect($task)->not->toBeNull();

    $page->click('@edit-task-button')
        ->assertPathIs("/tasks/{$task->id}/edit")
        ->clear('title')
        ->type('title', 'Ship the big release')
        ->select('status', 'in_progress')
        ->press('@save-task-button')
        ->assertSee('Task updated.')
        ->assertSeeIn('@task-title', 'Ship the big release')
        ->assertSeeIn('@task-status', 'In progress')
        ->click('@delete-task-button')
        ->assertVisible('@delete-task-dialog')
        ->click('@delete-task-cancel')
        ->assertPathIs("/tasks/{$task->id}")
        ->click('@delete-task-button')
        ->click('@delete-task-confirm')
        ->assertPathIs('/tasks')
        ->assertSee('Task deleted.');

    expect(Task::find($task->id))->toBeNull();
});

it('shows validation errors when creating a task', function () {
    browserLogin(user())
        ->navigate('/tasks/create')
        ->type('title', 'ab')
        ->press('@save-task-button')
        ->assertPathIs('/tasks/create')
        ->assertSeeIn('@error-title', 'at least 3 characters');
});

it('marks a task as done from the list and reopens it', function () {
    $user = user();
    $task = Task::factory()->for($user)->create(['title' => 'Water the plants']);

    browserLogin($user)
        ->navigate('/tasks')
        ->assertSeeIn("@task-status-{$task->id}", 'To do')
        ->click("@toggle-task-{$task->id}")
        ->assertSee('Task marked as done.')
        ->assertSeeIn("@task-status-{$task->id}", 'Done')
        ->click("@toggle-task-{$task->id}")
        ->assertSee('Task reopened.')
        ->assertSeeIn("@task-status-{$task->id}", 'To do');

    expect($task->fresh()->status)->toBe(TaskStatus::Todo);
});

it('searches and filters tasks', function () {
    $user = user();
    Task::factory()->for($user)->create(['title' => 'Buy groceries', 'priority' => 'low']);
    Task::factory()->for($user)->create(['title' => 'Fix login bug', 'priority' => 'high']);
    Task::factory()->for($user)->done()->create(['title' => 'Old finished thing', 'priority' => 'medium']);

    browserLogin($user)
        ->navigate('/tasks')
        ->assertSeeIn('@results-count', '3 tasks')
        ->type('@search-input', 'login')
        ->press('@search-button')
        ->assertSeeIn('@results-count', '1 task')
        ->assertSee('Fix login bug')
        ->assertDontSee('Buy groceries')
        ->click('@clear-filters')
        ->assertSeeIn('@results-count', '3 tasks')
        ->select('@filter-status', 'done')
        ->assertQueryStringHas('status', 'done')
        ->assertSee('Old finished thing')
        ->assertDontSee('Fix login bug')
        ->navigate('/tasks?search=nothing-matches-this')
        ->assertVisible('@tasks-empty')
        ->assertSee('Try changing or clearing your filters.');
});

it('paginates long task lists', function () {
    $user = user();
    Task::factory(12)->for($user)->create();

    browserLogin($user)
        ->navigate('/tasks')
        ->assertSeeIn('@results-count', '12 tasks')
        ->assertSeeIn('@pagination-summary', 'Page 1 of 2')
        ->click('@pagination-next')
        ->assertQueryStringHas('page', '2')
        ->assertSeeIn('@pagination-summary', 'Page 2 of 2')
        ->assertCount('[data-testid^="task-row-"]', 2);
});

it('prevents opening another user\'s task', function () {
    $other = Task::factory()->create(['title' => 'Top secret']);

    browserLogin(user())
        ->navigate("/tasks/{$other->id}")
        ->assertSeeIn('@error-code', '403')
        ->assertDontSee('Top secret');
});

it('shows a 404 page for unknown urls', function () {
    visit('/this-page-does-not-exist')
        ->assertSeeIn('@error-title', 'Page not found');
});
