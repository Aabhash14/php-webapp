<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = $request->user()->projects()
            ->withCount([
                'tasks',
                'tasks as done_tasks_count' => fn ($q) => $q->where('status', TaskStatus::Done),
            ])
            ->orderBy('name')
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('projects.create', ['project' => new Project(['color' => 'indigo'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $project = $request->user()->projects()->create($this->validated($request));

        return redirect()->route('projects.show', $project)->with('success', 'Project created.');
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()->orderByRaw("case status when 'done' then 1 else 0 end")->latest()->get();

        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $project->update($this->validated($request, $project));

        return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted. Its tasks were kept without a project.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'min:2', 'max:80',
                Rule::unique('projects')->where('user_id', $request->user()->id)->ignore($project?->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['required', Rule::in(Project::COLORS)],
        ], [
            'name.unique' => 'You already have a project with this name.',
        ]);
    }
}
