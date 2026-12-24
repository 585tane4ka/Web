<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Events\TaskCreated;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return TaskResource::collection($query->paginate(15));
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());

        TaskCreated::dispatch($task);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Task $task)
    {
        $includes = collect(explode(',', (string) $request->query('include', '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->intersect(['project', 'author', 'assignee', 'comments'])
            ->values()
            ->all();

        if ($includes !== []) {
            $task->load($includes);
        }

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task->fresh());
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent();
    }
}