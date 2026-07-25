<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = $request->user()->projects()->withCount('tasks')->latest()->get();

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('projects.create');
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        try {
            $project = $request->user()->projects()->create($request->validated());

            return redirect()->route('projects.show', $project)->with('success', 'Project created.');
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()->withErrors(['database' => 'We could not save this project. Please try again.']);
        }
    }

    public function show(Request $request, Project $project): View
    {
        $this->authorize('view', $project);
        $status = $request->string('status')->toString();
        if (! in_array($status, Task::STATUSES, true)) {
            $status = '';
        }
        $tasks = $project->tasks()->when($status, fn ($query) => $query->where('status', $status))->latest()->get();

        return view('projects.show', compact('project', 'tasks', 'status'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);
        try {
            $project->update($request->validated());

            return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()->withErrors(['database' => 'We could not update this project. Please try again.']);
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);
        try {
            $project->delete();

            return redirect()->route('projects.index')->with('success', 'Project deleted.');
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors(['database' => 'We could not delete this project. Please try again.']);
        }
    }
}
