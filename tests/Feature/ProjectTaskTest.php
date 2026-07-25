<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/projects')->assertRedirect('/login');
    }

    public function test_user_can_register_and_create_project_and_task(): void
    {
        $this->post('/register', ['name' => 'Ada', 'email' => 'ada@example.com', 'password' => 'password', 'password_confirmation' => 'password'])->assertRedirect('/projects');
        $this->post('/projects', ['title' => 'Launch', 'description' => 'Ship it'])->assertRedirect();
        $project = Project::firstOrFail();
        $this->post("/projects/{$project->id}/tasks", ['title' => 'Write copy', 'status' => 'To Do'])->assertRedirect();
        $this->assertDatabaseHas('tasks', ['project_id' => $project->id, 'title' => 'Write copy']);
    }

    public function test_validation_rejects_invalid_input(): void
    {
        $user = User::factory()->create();
        $project = $user->projects()->create(['title' => 'Work']);
        $this->actingAs($user)->post('/projects', ['title' => ''])->assertSessionHasErrors('title');
        $this->actingAs($user)->post("/projects/{$project->id}/tasks", ['title' => '', 'status' => 'Invalid'])->assertSessionHasErrors(['title', 'status']);
    }

    public function test_user_receives_403_for_another_users_resources(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $project = $owner->projects()->create(['title' => 'Private']);
        $task = $project->tasks()->create(['title' => 'Secret', 'status' => 'To Do']);
        $this->actingAs($intruder)->get("/projects/{$project->id}")->assertForbidden();
        $this->actingAs($intruder)->get("/projects/{$project->id}/tasks/{$task->id}")->assertForbidden();
    }

    public function test_changing_task_to_done_triggers_completion_alert(): void
    {
        $user = User::factory()->create();
        $project = $user->projects()->create(['title' => 'Work']);
        $task = $project->tasks()->create(['title' => 'Finish report', 'status' => 'In Progress']);
        $this->actingAs($user)->put("/projects/{$project->id}/tasks/{$task->id}", ['title' => $task->title, 'status' => 'Done'])
            ->assertRedirect("/projects/{$project->id}")->assertSessionHas('completed');
        $this->assertSame('Done', $task->fresh()->status);
    }

    public function test_tasks_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        $project = $user->projects()->create(['title' => 'Work']);
        $project->tasks()->create(['title' => 'Visible task', 'status' => 'Done']);
        $project->tasks()->create(['title' => 'Hidden task', 'status' => 'To Do']);
        $this->actingAs($user)->get("/projects/{$project->id}?status=Done")->assertOk()->assertSee('Visible task')->assertDontSee('Hidden task');
    }
}
