@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="container">
        <h1>Register</h1>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" class="form-control mb-3" value="{{ old('name') }}" maxlength="255" required>
            @error('name')
                <div class="alert theme-danger my-2" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="text" class="form-control mb-3" value="{{ old('email') }}"
                maxlength="255" autocomplete="email" required>

            @error('email')
                <div class="alert theme-danger my-2" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control mb-3" maxlength="72"
                autocomplete="new-password" required>
            @error('password')
                <div class="alert theme-danger my-2" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror    
            <label for="confirmation" class="form-label">Confirm password</label>
            <input id="confirmation" name="password_confirmation" type="password" class="form-control mb-3"
                autocomplete="new-password" required>
              @error('password_confirmation')
                <div class="alert theme-danger my-2" role="alert">
                    <p>{{ $message }}</p>
                </div>
            @enderror      
            <button class="btn btn-primary">Register</button>
        </form>
    </div>
@endsection
