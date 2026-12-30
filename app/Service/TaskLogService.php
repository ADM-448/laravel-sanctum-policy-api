<?php

namespace App\Service;

use App\Contracts\TaskLoggerInterface;
use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskLogService implements TaskLoggerInterface
{
    public function logCreated(Task $task): void
    {
        Log::info('Tarefa criada', [
            'task_id' => $task->id,
            'title' => $task->title,
        ]);
    }
}
