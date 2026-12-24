<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 3 тестовых пользователя
        $users = User::factory(3)->create();

        foreach ($users as $user) {
            // По 2 проекта для каждого пользователя
            $projects = Project::factory(2)->create([
                'user_id' => $user->id,
            ]);

            foreach ($projects as $project) {
                // По 5 задач для каждого проекта
                $tasks = Task::factory(5)->create([
                    'project_id' => $project->id,
                    'author_id' => $user->id,
                    'assigned_to' => $users->random()->id,
                ]);

                foreach ($tasks as $task) {
                    // По 2-3 комментария от разных пользователей
                    Comment::factory(rand(2, 3))
                        ->recycle($users)
                        ->create([
                            'task_id' => $task->id,
                        ]);
                }
            }
        }
    }
}