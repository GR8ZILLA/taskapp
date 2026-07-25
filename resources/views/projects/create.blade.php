@extends('layouts.app')
@section('title', 'New project')
@section('content')<div class="form-page"><a class="back" href="{{ route('projects.index') }}">← Projects</a><h1>Create a project</h1><p class="lead">Give your work a clear home.</p><form class="card form-card" method="POST" action="{{ route('projects.store') }}">@include('projects._form')</form></div>@endsection
