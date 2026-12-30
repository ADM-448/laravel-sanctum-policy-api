<?php

namespace App\Contracts;

use App\Models\Task;

interface TaskLoggerInterface
{
    public function logCreated(Task $task): void;
}
