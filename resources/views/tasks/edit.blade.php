@extends('layouts.app')
@section('title', 'Edit task')
@section('content')<div class="form-page"><a class="back" href="{{ route('projects.show', $project) }}">← {{ $project->title }}</a><p class="eyebrow">EDIT TASK</p><h1>{{ $task->title }}</h1><form class="card form-card" method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}">@include('tasks._form')</form></div>@endsection
