<?php

use App\Models\Project;
use App\Models\Task;

it('creates a project', function () {
    $user = user();

    $this->actingAs($user)->post('/projects', [
        'name' => 'Launch',
        'description' => 'Go live',
        'color' => 'emerald',
    ])->assertRedirect();

    expect($user->projects()->first())
        ->name->toBe('Launch')
        ->color->toBe('emerald');
});

it('requires a unique project name per user', function () {
    $user = user();
    Project::factory()->for($user)->create(['name' => 'Launch']);

    $this->actingAs($user)
        ->post('/projects', ['name' => 'Launch', 'color' => 'indigo'])
        ->assertSessionHasErrors(['name' => 'You already have a project with this name.']);

    // Another user may use the same name.
    $this->actingAs(user())
        ->post('/projects', ['name' => 'Launch', 'color' => 'indigo'])
        ->assertSessionHasNoErrors();
});

it('rejects an unknown colour', function () {
    $this->actingAs(user())
        ->post('/projects', ['name' => 'Launch', 'color' => 'chartreuse'])
        ->assertSessionHasErrors('color');
});

it('updates a project', function () {
    $project = Project::factory()->create();

    $this->actingAs($project->user)->put("/projects/{$project->id}", [
        'name' => 'Renamed',
        'color' => 'rose',
    ])->assertRedirect("/projects/{$project->id}");

    expect($project->fresh()->name)->toBe('Renamed');
});

it('keeps tasks when a project is deleted', function () {
    $project = Project::factory()->create();
    $task = Task::factory()->for($project->user)->create(['project_id' => $project->id]);

    $this->actingAs($project->user)->delete("/projects/{$project->id}")->assertRedirect('/projects');

    expect(Project::find($project->id))->toBeNull()
        ->and($task->fresh()->project_id)->toBeNull();
});

it('forbids access to another user\'s project', function () {
    $project = Project::factory()->create();

    $this->actingAs(user())->get("/projects/{$project->id}")->assertForbidden();
    $this->actingAs(user())->delete("/projects/{$project->id}")->assertForbidden();
});
