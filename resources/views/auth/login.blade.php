@extends('layouts.app')

@section('title', 'Login - '.config('app.name'))
@section('page-title', 'Login')
@section('page-subtitle', 'Sign in to access account security tools')

@section('content')
    <div class="kmp-card" style="max-width: 560px; margin: 0 auto;">
        @if (session('status'))
            <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 0.5rem; border: 1px solid #16a34a; color: #14532d; background: #dcfce7;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 0.5rem; border: 1px solid #dc2626; color: #7f1d1d; background: #fee2e2;">
                <strong>Login failed.</strong>
                <ul style="margin: 0.5rem 0 0 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.authenticate') }}" class="kmp-form-grid">
            @csrf

            <div class="kmp-field kmp-span-2">
                <label for="username">Username</label>
                <input class="kmp-input" id="username" type="text" name="username" required autofocus autocomplete="username">
            </div>

            <div class="kmp-field kmp-span-2">
                <label for="password">Password</label>
                <input class="kmp-input" id="password" type="password" name="password" required autocomplete="current-password">
            </div>

            <div class="kmp-btn-row kmp-span-2">
                <button type="submit" class="kmp-btn kmp-btn-primary">Log In</button>
            </div>
        </form>
    </div>
@endsection
