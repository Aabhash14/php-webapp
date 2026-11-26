<?php

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;

it('lists only the user\'s own tasks', function () {
    $user = user();
    Task::factory()->for($user)->create(['title' => 'Mine']);
    Task::factory()->create(['title' => 'Someone else']);

    $this->actingAs($user)->get('/tasks')
        ->assertOk()
        ->assertSee('Mine')
        ->assertDontSee('Someone else');
});

it('creates a task', function () {
    $user = user();
    $project = Project::factory()->for($user)->create();

    $this->actingAs($user)->post('/tasks', [
        'title' => 'Write tests',
        'description' => 'Lots of them',
        'status' => 'todo',
        'priority' => 'high',
        'due_date' => now()->addDay()->toDateString(),
        'project_id' => $project->id,
    ])->assertRedirect();

    expect($user->tasks()->first())
        ->title->toBe('Write tests')
        ->project_id->toBe($project->id);
});

it('validates task input', function (array $data, string $field) {
    $this->actingAs(user())->post('/tasks', array_merge([
        'title' => 'Valid title',
        'status' => 'todo',
        'priority' => 'medium',
    ], $data))->assertSessionHasErrors($field);
})->with([
    'missing title' => [['title' => ''], 'title'],
    'short title' => [['title' => 'ab'], 'title'],
    'long title' => [['title' => str_repeat('a', 121)], 'title'],
    'bad status' => [['status' => 'archived'], 'status'],
    'bad priority' => [['priority' => 'urgent'], 'priority'],
    'bad date' => [['due_date' => 'not-a-date'], 'due_date'],
]);

it('does not allow assigning a task to someone else\'s project', function () {
    $this->actingAs(user())->post('/tasks', [
        'title' => 'Sneaky',
        'status' => 'todo',
        'priority' => 'low',
        'project_id' => Project::factory()->create()->id,
    ])->assertSessionHasErrors('project_id');
});

it('updates a task', function () {
    $task = Task::factory()->create();

    $this->actingAs($task->user)->put("/tasks/{$task->id}", [
        'title' => 'Renamed',
        'status' => 'in_progress',
        'priority' => 'low',
    ])->assertRedirect("/tasks/{$task->id}");

    expect($task->fresh())
        ->title->toBe('Renamed')
        ->status->toBe(TaskStatus::InProgress);
});

it('toggles a task between done and todo', function () {
    $task = Task::factory()->create();

    $this->actingAs($task->user)->patch("/tasks/{$task->id}/toggle");
    expect($task->fresh())
        ->status->toBe(TaskStatus::Done)
        ->completed_at->not->toBeNull();

    $this->actingAs($task->user)->patch("/tasks/{$task->id}/toggle");
    expect($task->fresh())
        ->status->toBe(TaskStatus::Todo)
        ->completed_at->toBeNull();
});

it('deletes a task', function () {
    $task = Task::factory()->create();

    $this->actingAs($task->user)->delete("/tasks/{$task->id}")->assertRedirect('/tasks');

    expect(Task::find($task->id))->toBeNull();
});

it('forbids access to another user\'s task', function (string $method, string $suffix) {
    $task = Task::factory()->create();

    $this->actingAs(user())
        ->call($method, "/tasks/{$task->id}{$suffix}", ['title' => 'x', 'status' => 'todo', 'priority' => 'low'])
        ->assertForbidden();
})->with([
    'view' => ['GET', ''],
    'edit' => ['GET', '/edit'],
    'update' => ['PUT', ''],
    'toggle' => ['PATCH', '/toggle'],
    'delete' => ['DELETE', ''],
]);

it('returns 404 for a missing task', function () {
    $this->actingAs(user())->get('/tasks/9999')->assertNotFound();
});

describe('filtering', function () {
    beforeEach(function () {
        $this->user = user();
        $this->project = Project::factory()->for($this->user)->create();

        Task::factory()->for($this->user)->create(['title' => 'Alpha report', 'priority' => 'high']);
        Task::factory()->for($this->user)->done()->create(['title' => 'Beta cleanup', 'priority' => 'low']);
        Task::factory()->for($this->user)->overdue()->create(['title' => 'Gamma overdue', 'priority' => 'medium', 'project_id' => $this->project->id]);
    });

    it('searches by title', function () {
        $this->actingAs($this->user)->get('/tasks?search=alpha')
            ->assertSee('Alpha report')->assertDontSee('Beta cleanup');
    });

    it('filters by status', function () {
        $this->actingAs($this->user)->get('/tasks?status=done')
            ->assertSee('Beta cleanup')->assertDontSee('Alpha report');
    });

    it('filters by priority', function () {
        $this->actingAs($this->user)->get('/tasks?priority=high')
            ->assertSee('Alpha report')->assertDontSee('Gamma overdue');
    });

    it('filters by project', function () {
        $this->actingAs($this->user)->get("/tasks?project={$this->project->id}")
            ->assertSee('Gamma overdue')->assertDontSee('Alpha report');
    });

    it('filters overdue tasks', function () {
        $this->actingAs($this->user)->get('/tasks?overdue=1')
            ->assertSee('Gamma overdue')->assertDontSee('Alpha report');
    });

    it('ignores invalid filter values gracefully', function () {
        $this->actingAs($this->user)->get('/tasks?status=bogus')->assertSessionHasErrors('status');
    });
});

it('paginates tasks', function () {
    $user = user();
    Task::factory(15)->for($user)->create();

    $this->actingAs($user)->get('/tasks')->assertSee('15 tasks');
    $this->actingAs($user)->get('/tasks?page=2')->assertOk();
});
