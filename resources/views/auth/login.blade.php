@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="auth-shell"><section><p class="eyebrow">WELCOME BACK</p><h1>Make progress<br>feel simple.</h1><p class="lead">A quiet place for your projects, tasks, and next steps.</p></section>
<form class="card auth-card" method="POST" action="{{ route('login') }}">@csrf<h2>Log in</h2><p class="muted">Continue where you left off.</p>
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
<label>Password<input type="password" name="password" required></label>
<label class="check"><input type="checkbox" name="remember"> Keep me signed in</label>
<button class="button full">Log in</button><p class="center muted">New here? <a href="{{ route('register') }}">Create an account</a></p></form></div>
@endsection
