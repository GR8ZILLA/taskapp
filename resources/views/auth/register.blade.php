@extends('layouts.app')
@section('title', 'Create account')
@section('content')
<div class="auth-shell"><section><p class="eyebrow">GET STARTED</p><h1>Less clutter.<br>More momentum.</h1><p class="lead">Turn ambitious projects into clear, achievable tasks.</p></section>
<form class="card auth-card" method="POST" action="{{ route('register') }}">@csrf<h2>Create account</h2><p class="muted">Free, simple, and ready in seconds.</p>
<label>Name<input name="name" value="{{ old('name') }}" required autofocus></label><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password<input type="password" name="password" required></label><label>Confirm password<input type="password" name="password_confirmation" required></label>
<button class="button full">Create account</button><p class="center muted">Already a member? <a href="{{ route('login') }}">Log in</a></p></form></div>
@endsection
