@csrf
@if(isset($project)) @method('PUT') @endif
<label>Project title<input name="title" value="{{ old('title', $project->title ?? '') }}" placeholder="e.g. Website redesign" required autofocus></label>
<label>Description <span class="optional">Optional</span><textarea name="description" rows="5" placeholder="What does success look like?">{{ old('description', $project->description ?? '') }}</textarea></label>
<div class="actions"><a class="button secondary" href="{{ isset($project) ? route('projects.show', $project) : route('projects.index') }}">Cancel</a><button class="button">{{ isset($project) ? 'Save changes' : 'Create project' }}</button></div>
