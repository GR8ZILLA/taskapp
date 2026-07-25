@extends('layouts.app')
@section('title', 'Projects')
@section('content')
<div class="page-head"><div><p class="eyebrow">YOUR WORKSPACE</p><h1>Projects</h1><p class="lead">Everything important, in one calm place.</p></div><a class="button" href="{{ route('projects.create') }}">＋ New project</a></div>
@if($projects->isEmpty())<div class="empty card"><div class="empty-icon">◇</div><h2>Your next big thing starts here.</h2><p class="muted">Create a project, then break it into manageable tasks.</p><a class="button" href="{{ route('projects.create') }}">Create first project</a></div>
@else<div class="grid">@foreach($projects as $project)<article class="card project-card"><div class="card-top"><span class="project-icon">{{ strtoupper(substr($project->title, 0, 1)) }}</span><span class="muted small">{{ $project->tasks_count }} {{ Str::plural('task', $project->tasks_count) }}</span></div><h2><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h2><p class="muted clamp">{{ $project->description ?: 'No description yet.' }}</p><a class="arrow-link" href="{{ route('projects.show', $project) }}">Open project →</a></article>@endforeach</div>@endif
@endsection
