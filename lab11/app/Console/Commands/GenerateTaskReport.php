<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id= : Filter tasks by project ID}';

    protected $description = 'Generate a console report of tasks';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query()->orderBy('id');

        if ($projectId !== null && $projectId !== '') {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get(['id', 'title', 'status', 'due_date']);

        if ($tasks->isEmpty()) {
            $this->warn('Завдань не знайдено.');
            return self::SUCCESS;
        }

        $this->info('Знайдено завдань: ' . $tasks->count());

        $rows = $tasks->map(fn (Task $task) => [
            $task->id,
            $task->title,
            $task->status,
            $task->due_date ?? '—',
        ])->toArray();

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $rows
        );

        return self::SUCCESS;
    }
}