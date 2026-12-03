@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="container">
        <h1>Login</h1>
        @if (session("error") )
             <div class="alert theme-danger my-2" role="alert">
                    <p>{{ session("error") }}</p>
                </div>
        @endif
        <form method="POST" action="{{ route("auth.login") }}">
            @csrf
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}"
                autocomplete="email" required>
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control mb-3" autocomplete="current-password"
                required>
            <button class="btn btn-primary">Login</button>
        </form>
    </div>
@endsection
