<?php

namespace App\Actions;

use App\Models\Task;

class CompleteTaskAction
{
    public function execute(Task $task): Task
    {
        $task->update([
            'is_done' => true,
        ]);

        return $task;
    }
}
