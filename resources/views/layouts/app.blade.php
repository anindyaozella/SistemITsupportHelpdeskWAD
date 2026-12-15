<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IT Support Helpdesk</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
@if(auth()->check())
<aside class="sidebar">
    <div class="brand"><div class="brand-logo">IT</div><div><b>HELPDESK</b><small>IT Support System</small></div></div>
    <nav>
        <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a class="{{ request()->routeIs('technicians.*') ? 'active' : '' }}" href="{{ route('technicians.index') }}">👨‍💻 Data Teknisi</a>
        <a class="{{ request()->routeIs('skills') ? 'active' : '' }}" href="{{ route('skills') }}">🛠️ Keahlian</a>
    </nav>
    <div class="admin"><b>{{ auth()->user()->name }}</b><small>Administrator</small>
        <form method="POST" action="{{ route('logout') }}">@csrf<button>Logout</button></form>
    </div>
</aside>
<main>
    @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
@else
    @yield('content')
@endif
</body>
</html>
