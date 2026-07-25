<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Clarity') · Clarity</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="nav">
    <a class="brand" href="{{ route('projects.index') }}"><span>✓</span> Clarity</a>
    @auth
        <div class="nav-right"><span class="muted">{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="link-button">Log out</button></form></div>
    @endauth
</nav>
<main class="container">
    @if (session('success')) <div class="alert success">{{ session('success') }}</div> @endif
    @if (session('completed')) <div class="alert completed"><span>🎉</span><div><strong>Task completed</strong><br>{{ session('completed') }}</div></div> @endif
    @if ($errors->any()) <div class="alert error"><strong>Please check the form.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @yield('content')
</main>
</body>
</html>
