<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Task;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Interactively create a new task';

    public function handle(): int
    {
        $title = $this->ask('Назва завдання');
        $description = $this->ask('Опис завдання (необов\'язково)', '');
        $projectId = $this->ask('ID проєкту', '1');
        $dueDate = $this->ask('Дедлайн (YYYY-MM-DD, необов\'язково)', '');
        $assignedTo = $this->ask('ID виконавця (необов\'язково)', '');

        $status = $this->choice(
            'Оберіть статус завдання',
            ['new', 'in_progress', 'done'],
            0
        );

        if (!$this->confirm('Зберегти завдання в базі даних?', true)) {
            $this->warn('Створення завдання скасовано.');
            return self::SUCCESS;
        }

        $task = Task::create([
            'title' => $title,
            'description' => $description !== '' ? $description : null,
            'status' => $status,
            'project_id' => (int) $projectId,
            'author_id' => 1,
            'assigned_to' => $assignedTo !== '' ? (int) $assignedTo : null,
            'due_date' => $dueDate !== '' ? $dueDate : null,
        ]);

        TaskCreated::dispatch($task);

        $this->info("Завдання успішно створено з ID: {$task->id}");

        return self::SUCCESS;
    }
}