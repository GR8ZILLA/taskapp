@extends('layouts.app')
@section('title', 'New task')
@section('content')<div class="form-page"><a class="back" href="{{ route('projects.show', $project) }}">← {{ $project->title }}</a><p class="eyebrow">NEW TASK</p><h1>What’s the next step?</h1><p class="lead">Keep it specific and achievable.</p><form class="card form-card" method="POST" action="{{ route('projects.tasks.store', $project) }}">@include('tasks._form')</form></div>@endsection
