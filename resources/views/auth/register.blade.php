@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="panel">
        <h1>Register</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Full Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name">
            @error('name') <p class="error">{{ $message }}</p> @enderror

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label for="password">Password (at least 8 characters)</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

            <button type="submit">Create Account</button>
        </form>
        <p>Already registered? <a href="{{ route('login') }}">Log in</a>.</p>
    </section>
@endsection
