<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $tasks = $user->tasks();

        $total = (clone $tasks)->count();
        $done = (clone $tasks)->where('status', TaskStatus::Done)->count();

        return view('dashboard', [
            'stats' => [
                'total' => $total,
                'todo' => (clone $tasks)->where('status', TaskStatus::Todo)->count(),
                'in_progress' => (clone $tasks)->where('status', TaskStatus::InProgress)->count(),
                'done' => $done,
                'overdue' => (clone $tasks)->overdue()->count(),
                'projects' => $user->projects()->count(),
                'completion' => $total > 0 ? (int) round($done / $total * 100) : 0,
            ],
            'overdueTasks' => (clone $tasks)->overdue()->with('project')->orderBy('due_date')->limit(5)->get(),
            'upcomingTasks' => (clone $tasks)
                ->where('status', '!=', TaskStatus::Done)
                ->whereDate('due_date', '>=', today())
                ->with('project')
                ->orderBy('due_date')
                ->limit(5)
                ->get(),
            'recentTasks' => (clone $tasks)->with('project')->latest()->limit(5)->get(),
        ]);
    }
}
