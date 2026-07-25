<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function create(Project $project): View
    {
        $this->authorize('view', $project);

        return view('tasks.create', compact('project'));
    }

    public function store(TaskRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('view', $project);
        try {
            $project->tasks()->create($request->validated());

            return redirect()->route('projects.show', $project)->with('success', 'Task created.');
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()->withErrors(['database' => 'We could not save this task. Please try again.']);
        }
    }

    public function show(Project $project, Task $task): View
    {
        $this->ensureTaskBelongsToProject($project, $task);
        $this->authorize('view', $task);

        return view('tasks.show', compact('project', 'task'));
    }

    public function edit(Project $project, Task $task): View
    {
        $this->ensureTaskBelongsToProject($project, $task);
        $this->authorize('update', $task);

        return view('tasks.edit', compact('project', 'task'));
    }

    public function update(TaskRequest $request, Project $project, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToProject($project, $task);
        $this->authorize('update', $task);
        $justCompleted = $task->status !== 'Done' && $request->validated('status') === 'Done';
        try {
            $task->update($request->validated());
            $message = $justCompleted ? "Nice work — {$task->title} is complete!" : 'Task updated.';

            return redirect()->route('projects.show', $project)->with($justCompleted ? 'completed' : 'success', $message);
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()->withErrors(['database' => 'We could not update this task. Please try again.']);
        }
    }

    public function destroy(Project $project, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToProject($project, $task);
        $this->authorize('delete', $task);
        try {
            $task->delete();

            return redirect()->route('projects.show', $project)->with('success', 'Task deleted.');
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors(['database' => 'We could not delete this task. Please try again.']);
        }
    }

    private function ensureTaskBelongsToProject(Project $project, Task $task): void
    {
        abort_unless($task->project_id === $project->id, 404);
    }
}
