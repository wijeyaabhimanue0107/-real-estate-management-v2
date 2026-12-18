@extends('layouts.app')

@section('title', 'Log In')

@section('content')
    <section class="panel">
        <h1>Log In</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label>
                <input type="checkbox" name="remember" value="1" style="width: auto">
                Remember me
            </label>
            <button type="submit">Log In</button>
        </form>
        <p>Need an account? <a href="{{ route('register') }}">Register</a>.</p>
    </section>
@endsection
