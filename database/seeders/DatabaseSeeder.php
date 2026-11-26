<?php

namespace Database\Seeders;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo data for manual and automated QA.
 *
 * Accounts (password for all: "password"):
 *   admin@example.com  - admin, with projects and tasks
 *   demo@example.com   - regular member, with projects and tasks
 *   empty@example.com  - regular member with no data (empty states)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Ada Admin',
            'email' => 'admin@example.com',
        ]);

        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);

        User::factory()->create([
            'name' => 'Empty User',
            'email' => 'empty@example.com',
        ]);

        User::factory(8)->create();

        foreach ([$admin, $demo] as $user) {
            $this->seedWorkspace($user);
        }
    }

    private function seedWorkspace(User $user): void
    {
        $website = Project::factory()->for($user)->create([
            'name' => 'Website Redesign',
            'description' => 'Refresh the marketing site with the new brand.',
            'color' => 'indigo',
        ]);
        $mobile = Project::factory()->for($user)->create([
            'name' => 'Mobile App',
            'description' => 'Launch v2 of the iOS and Android app.',
            'color' => 'emerald',
        ]);
        $personal = Project::factory()->for($user)->create([
            'name' => 'Personal',
            'description' => null,
            'color' => 'amber',
        ]);

        $tasks = [
            [$website, 'Design new homepage hero', TaskStatus::InProgress, TaskPriority::High, 2],
            [$website, 'Write copy for pricing page', TaskStatus::Todo, TaskPriority::Medium, 5],
            [$website, 'Set up analytics', TaskStatus::Done, TaskPriority::Low, -4],
            [$website, 'Fix broken footer links', TaskStatus::Todo, TaskPriority::High, -2],
            [$mobile, 'Implement push notifications', TaskStatus::InProgress, TaskPriority::High, 7],
            [$mobile, 'Submit build to App Store', TaskStatus::Todo, TaskPriority::Medium, 14],
            [$mobile, 'Crash on login screen', TaskStatus::Todo, TaskPriority::High, -1],
            [$mobile, 'Update onboarding illustrations', TaskStatus::Done, TaskPriority::Low, null],
            [$personal, 'Renew passport', TaskStatus::Todo, TaskPriority::Medium, 21],
            [$personal, 'Book dentist appointment', TaskStatus::Done, TaskPriority::Low, null],
            [null, 'Read "Clean Architecture"', TaskStatus::Todo, TaskPriority::Low, null],
            [null, 'Prepare quarterly report', TaskStatus::InProgress, TaskPriority::High, 3],
        ];

        foreach ($tasks as [$project, $title, $status, $priority, $dueInDays]) {
            Task::factory()->for($user)->create([
                'project_id' => $project?->id,
                'title' => $title,
                'status' => $status,
                'priority' => $priority,
                'due_date' => $dueInDays === null ? null : today()->addDays($dueInDays),
            ]);
        }

        // Extra filler so the task list paginates (10 per page).
        Task::factory(8)->for($user)->create(['project_id' => $website->id]);
    }
}
