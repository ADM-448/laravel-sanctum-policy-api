<?php

namespace App\Http\Controllers;

use App\Actions\CompleteTaskAction;
use App\Actions\CreateTaskAction;
use App\Actions\UpdateTaskAction;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {

        return TaskResource::collection(Task::paginate(15));
    }

    public function store(StoreTaskRequest $request, CreateTaskAction $createTask)
    {

        $dados = $request->validated();

        $task = $createTask->execute($dados['title']);

        return new TaskResource($task);
    }

    public function complete(Task $task, CompleteTaskAction $completeTask)
    {
        $task = $completeTask->execute($task);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task, UpdateTaskAction $updateTask)
    {
        $task = $updateTask->execute($task, $request->validated());

        return new TaskResource($task);
    }

    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent();
    }
}
