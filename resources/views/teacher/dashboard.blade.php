@extends('layouts.app')

@section('title', 'Teacher Dashboard - '.config('app.name'))
@section('page-title', 'Teacher Dashboard')
@section('page-subtitle', 'Personal dashboard for your teacher account')

@section('content')
    <div class="kmp-grid kmp-grid-2" style="margin-bottom: 1rem;">
        <section class="kmp-card">
            <h2 class="kmp-section-title">Account</h2>
            <p class="kmp-muted" style="margin-bottom: 0.25rem;">Username</p>
            <p style="margin: 0 0 0.75rem 0;">{{ $account->username }}</p>

            <p class="kmp-muted" style="margin-bottom: 0.25rem;">Role</p>
            <p style="margin: 0 0 0.75rem 0;">{{ ucfirst($account->role) }}</p>

            <p class="kmp-muted" style="margin-bottom: 0.25rem;">Email</p>
            <p style="margin: 0;">{{ $account->email }}</p>
        </section>

        <section class="kmp-card">
            <h2 class="kmp-section-title">Teacher Profile</h2>
            @if ($teacher)
                <p style="margin: 0 0 0.5rem 0;"><strong>Name:</strong> {{ $teacher->full_name }}</p>
                <p style="margin: 0 0 0.5rem 0;"><strong>Contact:</strong> {{ $teacher->contactno }}</p>
                <p style="margin: 0;">{{ $teacher->description ?: 'No description provided.' }}</p>
            @else
                <p class="kmp-muted" style="margin: 0;">No linked teacher record yet.</p>
            @endif
        </section>
    </div>

    <section class="kmp-card">
        <div class="kmp-btn-row">
            <a href="{{ route('studentMgmtHome') }}" class="kmp-btn kmp-btn-primary">Open Student Hub</a>
            <a href="{{ route('students.index') }}" class="kmp-btn kmp-btn-soft">Manage Students</a>
            <a href="{{ route('password.update.page') }}" class="kmp-btn kmp-btn-soft">Change Password</a>
        </div>
    </section>
@endsection
