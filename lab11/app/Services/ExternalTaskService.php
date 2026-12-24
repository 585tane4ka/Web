<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalTaskService
{
    private string $baseUrl = 'https://jsonplaceholder.typicode.com';

    public function getExternalTasks(): array
    {
        return $this->request('get', '/todos');
    }

    public function getExternalTaskById(int|string $id): array
    {
        return $this->request('get', "/todos/{$id}");
    }

    public function sendTaskData(array $data): array
    {
        $payload = [
            'title' => $data['title'],
            'completed' => (bool) ($data['completed'] ?? false),
            'userId' => (int) ($data['userId'] ?? 1),
        ];

        return $this->request('post', '/todos', $payload);
    }

    private function request(string $method, string $uri, array $payload = []): array
    {
        $url = $this->baseUrl . $uri;

        try {
            $client = Http::timeout(5)->acceptJson();
            $response = $method === 'post'
                ? $client->post($url, $payload)
                : $client->get($url);

            if ($response->successful()) {
                Log::info('External API request succeeded', [
                    'method' => strtoupper($method),
                    'url' => $url,
                    'status' => $response->status(),
                ]);

                return [
                    'ok' => true,
                    'status' => $response->status(),
                    'data' => $response->json() ?? [],
                ];
            }

            if ($response->failed()) {
                Log::error('External API request failed', [
                    'method' => strtoupper($method),
                    'url' => $url,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            return [
                'ok' => false,
                'status' => $response->status(),
                'error' => 'External API returned an unsuccessful status.',
                'data' => $response->json() ?? [],
            ];
        } catch (ConnectionException $e) {
            Log::error('External API connection error', [
                'method' => strtoupper($method),
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status' => 502,
                'error' => 'Failed to connect to external API.',
            ];
        }
    }
}