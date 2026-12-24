<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    public function created(Task $task): void
    {
        Log::info('Task created', [
            'id' => $task->id,
            'title' => $task->title,
            'status' => $task->status,
        ]);
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            Log::info('Task status changed', [
                'id' => $task->id,
                'old_status' => $task->getOriginal('status'),
                'new_status' => $task->status,
            ]);
        }
    }

    public function deleted(Task $task): void
    {
        Log::info('Task deleted', [
            'id' => $task->id,
            'title' => $task->title,
        ]);
    }
}