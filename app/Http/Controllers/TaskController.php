<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public const PER_PAGE = 10;

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(TaskStatus::class)],
            'priority' => ['nullable', Rule::enum(TaskPriority::class)],
            'project' => ['nullable', 'integer'],
            'sort' => ['nullable', Rule::in(['newest', 'oldest', 'due_date', 'priority', 'title'])],
            'overdue' => ['nullable', 'boolean'],
        ]);

        $query = $request->user()->tasks()->with('project');

        if ($search = $filters['search'] ?? null) {
            $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%"));
        }
        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }
        if ($priority = $filters['priority'] ?? null) {
            $query->where('priority', $priority);
        }
        if ($project = $filters['project'] ?? null) {
            $query->where('project_id', $project);
        }
        if (! empty($filters['overdue'])) {
            $query->overdue();
        }

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest()->orderBy('id'),
            'due_date' => $query->orderByRaw('due_date is null')->orderBy('due_date'),
            'priority' => $query->orderByRaw("case priority when 'high' then 0 when 'medium' then 1 else 2 end")->latest(),
            'title' => $query->orderBy('title'),
            default => $query->latest()->orderByDesc('id'),
        };

        return view('tasks.index', [
            'tasks' => $query->paginate(self::PER_PAGE)->withQueryString(),
            'projects' => $request->user()->projects()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('tasks.create', [
            'task' => new Task([
                'status' => TaskStatus::Todo,
                'priority' => TaskPriority::Medium,
                'project_id' => $request->integer('project') ?: null,
            ]),
            'projects' => $request->user()->projects()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $task = $request->user()->tasks()->create($this->validated($request));

        return redirect()->route('tasks.show', $task)->with('success', 'Task created.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        return view('tasks.show', ['task' => $task->load('project')]);
    }

    public function edit(Request $request, Task $task): View
    {
        $this->authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'projects' => $request->user()->projects()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $task->update($this->validated($request));

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated.');
    }

    public function toggle(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $task->update([
            'status' => $task->status === TaskStatus::Done ? TaskStatus::Todo : TaskStatus::Done,
        ]);

        return back()->with('success', $task->status === TaskStatus::Done ? 'Task marked as done.' : 'Task reopened.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'due_date' => ['nullable', 'date', 'after_or_equal:2000-01-01'],
            'project_id' => [
                'nullable',
                Rule::exists('projects', 'id')->where('user_id', $request->user()->id),
            ],
        ], [
            'project_id.exists' => 'The selected project is invalid.',
        ]);
    }
}
