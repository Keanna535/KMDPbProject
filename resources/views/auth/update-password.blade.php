@extends('layouts.app')

@section('title', 'Update Password - '.config('app.name'))
@section('page-title', 'Update Password')
@section('page-subtitle', 'Secure your account with a new password')

@section('content')
    <div class="kmp-card" style="max-width: 640px; margin: 0 auto;">
        @if (session('status'))
            <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 0.5rem; border: 1px solid #16a34a; color: #14532d; background: #dcfce7;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-radius: 0.5rem; border: 1px solid #dc2626; color: #7f1d1d; background: #fee2e2;">
                <strong>Update failed.</strong>
                <ul style="margin: 0.5rem 0 0 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($user)
            <p class="kmp-muted" style="margin-bottom: 1rem;">
                Signed in as <strong>{{ $user->username }}</strong>
            </p>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="kmp-form-grid">
            @csrf
            @method('PUT')
            <input type="hidden" name="user_id" value="{{ $user->id }}">

            <div class="kmp-field kmp-span-2">
                <label for="current_password">Current Password</label>
                <input class="kmp-input" id="current_password" type="password" name="current_password" required autocomplete="current-password">
            </div>

            <div class="kmp-field kmp-span-2">
                <label for="password">New Password</label>
                <input class="kmp-input" id="password" type="password" name="password" required autocomplete="new-password">
            </div>

            <div class="kmp-field kmp-span-2">
                <label for="password_confirmation">Confirm New Password</label>
                <input class="kmp-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="kmp-btn-row kmp-span-2">
                <button type="submit" class="kmp-btn kmp-btn-primary">Update Password</button>
            </div>
        </form>
    </div>
@endsection
