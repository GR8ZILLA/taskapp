@csrf
@if(isset($task)) @method('PUT') @endif
<label>Task title<input name="title" value="{{ old('title', $task->title ?? '') }}" placeholder="What needs to happen?" required autofocus></label>
<label>Description <span class="optional">Optional</span><textarea name="description" rows="4" placeholder="Add helpful context or notes">{{ old('description', $task->description ?? '') }}</textarea></label>
<label>Status<select name="status" required>@foreach(App\Models\Task::STATUSES as $status)<option value="{{ $status }}" @selected(old('status', $task->status ?? 'To Do') === $status)>{{ $status }}</option>@endforeach</select></label>
<div class="actions"><a class="button secondary" href="{{ route('projects.show', $project) }}">Cancel</a><button class="button">{{ isset($task) ? 'Save changes' : 'Create task' }}</button></div>
