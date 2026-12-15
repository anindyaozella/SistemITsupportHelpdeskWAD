@extends('layouts.app')
@section('content')
<div class="login">
    <div class="login-box">
        <div class="logo">IT</div>
        <h1>IT Support Helpdesk</h1>
        <p>Modul Teknisi / Support Staff</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            @if($errors->any())<p id="error">{{ $errors->first() }}</p>@endif
            <button type="submit">Login</button>
        </form>
    </div>
</div>
@endsection
