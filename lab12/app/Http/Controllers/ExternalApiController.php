<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function __construct(
        private readonly ExternalTaskService $externalTaskService
    ) {
    }

    public function index(): JsonResponse
    {
        $result = $this->externalTaskService->getExternalTasks();

        return response()->json($result, $result['ok'] ? 200 : $result['status']);
    }

    public function show(int $id): JsonResponse
    {
        $result = $this->externalTaskService->getExternalTaskById($id);

        return response()->json($result, $result['ok'] ? 200 : $result['status']);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
            'userId' => ['sometimes', 'integer', 'min:1'],
        ]);

        $result = $this->externalTaskService->sendTaskData($validated);

        return response()->json($result, $result['ok'] ? 201 : $result['status']);
    }
}