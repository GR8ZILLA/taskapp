@extends('layouts.app')
@section('title', 'Edit project')
@section('content')<div class="form-page"><a class="back" href="{{ route('projects.show', $project) }}">← {{ $project->title }}</a><h1>Edit project</h1><form class="card form-card" method="POST" action="{{ route('projects.update', $project) }}">@include('projects._form')</form></div>@endsection
