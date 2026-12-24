<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly Task $task
    ) {
    }

    public function handle(): void
    {
        $token = config('services.telegram.token') ?? env('TELEGRAM_BOT_TOKEN');
        $chatId = config('services.telegram.chat_id') ?? env('TELEGRAM_CHAT_ID');

        if (empty($token) || empty($chatId)) {
            Log::error('Telegram notification skipped: missing token or chat_id', [
                'task_id' => $this->task->id,
            ]);
            return;
        }

        $title = e($this->task->title ?? '');
        $status = e((string) ($this->task->status ?? 'new'));
        $assignee = e((string) ($this->task->assigned_to ?? '-'));
        $deadline = e((string) ($this->task->deadline ?? '-'));

        $text = "<b>Нове завдання</b>\n"
            . "Назва: {$title}\n"
            . "Статус: {$status}\n"
            . "Виконавець: {$assignee}\n"
            . "Дедлайн: {$deadline}";

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        try {
            $response = Http::timeout(5)->post($url, [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);

            if ($response->successful()) {
                Log::info('Telegram notification sent', [
                    'task_id' => $this->task->id,
                    'status' => $response->status(),
                ]);
                return;
            }

            Log::error('Telegram notification failed', [
                'task_id' => $this->task->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Telegram notification exception', [
                'task_id' => $this->task->id,
                'message' => $e->getMessage(),
            ]);
        }
    }
}