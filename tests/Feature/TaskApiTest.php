<?php

namespace Tests\Feature;

use App\Contracts\TaskLoggerInterface;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_a_task(): void
    {
        $fakeLogger = new class implements TaskLoggerInterface
        {
            public bool $called = false;

            public function logCreated(Task $task): void
            {
                $this->called = true;
            }
        };

        $this->app->instance(TaskLoggerInterface::class, $fakeLogger);

        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/tasks', [
            'title' => 'Estudar Testes',
        ]);

        $response->assertStatus(201);
        $this->assertTrue($fakeLogger->called);
    }

    public function test_cannot_create_task_without_title(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/tasks', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_can_update_a_task(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $task = Task::create([
            'title' => 'Antigo',
            'is_done' => false,
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}", [
            'title' => 'Atualizado',
            'is_done' => true,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.title', 'Atualizado')
            ->assertJsonPath('data.is_done', true);
    }

    public function test_can_show_a_task(): void
    {
        $task = Task::create([
            'title' => 'Ver detalhe',
            'is_done' => false,
        ]);
        Sanctum::actingAs(User::factory()->create());

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200) // valida status 200
            ->assertJsonPath('data.title', 'Ver detalhe'); // ve no json se o valor data.title é Ver detalhe

    }

    public function test_can_delete_a_task(): void
    {
        $task = Task::create([
            'title' => 'Apagar esta',
            'is_done' => false,
        ]);
        Sanctum::actingAs(User::factory()->create());

        $response = $this->deleteJson("/api/tasks/{$task->id}");
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);

    }
}
