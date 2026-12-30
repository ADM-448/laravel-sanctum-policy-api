<?php

namespace App\Actions;

use App\Contracts\TaskLoggerInterface;
use App\Models\Task;

class CreateTaskAction
{
    public function __construct(
        private TaskLoggerInterface $taskLog,
    ) {}

    public function execute(string $title): Task
    {
        $task = Task::create([
            'title' => $title,
            'is_done' => false,

        ]);
        $this->taskLog->logCreated($task);

        return $task;
    }
}
