<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Task;
use App\Jobs\LogTaskCreated;
use Illuminate\Support\Facades\Queue;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_is_dispatched_when_task_is_created()
    {
        Queue::fake();

        $response = $this->post('/tasks', [
            'title' => 'Task with job',
            // agrega otros campos si tu store los requiere
        ]);

        $response->assertRedirect('/tasks');

        Queue::assertPushed(LogTaskCreated::class, function ($job) {
            return $job->task->title === 'Task with job';
        });
    }

    #[Test]
    public function it_loads_the_tasks_page()
    {
        $response = $this->get('/tasks');

        $response->assertStatus(200);
        $response->assertSee('Tasks');
    }

    #[Test]
    public function it_creates_a_task()
    {
        $response = $this->post('/tasks', [
            'title' => 'My Test Task'
        ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'My Test Task'
        ]);

        $response->assertRedirect('/tasks');
    }

    #[Test]
    public function it_fails_if_title_is_missing()
    {
        $response = $this->post('/tasks', [
            'title' => ''
        ]);

        $response->assertSessionHasErrors('title');
    }

    #[Test]
    public function it_updates_a_task()
    {
        $task = Task::factory()->create();

        $response = $this->put("/tasks/{$task->id}", [
            'title' => 'Updated Title'
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title'
        ]);

        $response->assertRedirect('/tasks');
    }

    #[Test]
    public function it_deletes_a_task()
    {
        $task = Task::factory()->create();

        $response = $this->delete("/tasks/{$task->id}");

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id
        ]);

        $response->assertRedirect('/tasks');
    }
}
