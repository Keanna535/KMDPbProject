@extends('layouts.app')

@section('title', 'Student Dashboard - '.config('app.name'))
@section('page-title', 'Student Dashboard')
@section('page-subtitle', 'Personal dashboard for your student account')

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
            <h2 class="kmp-section-title">Student Profile</h2>
            @if ($student)
                <p style="margin: 0 0 0.5rem 0;"><strong>Name:</strong> {{ $student->full_name }}</p>
                <p style="margin: 0 0 0.5rem 0;"><strong>Contact:</strong> {{ $student->contactno }}</p>
                <p style="margin: 0 0 0.5rem 0;"><strong>Degree:</strong> {{ $student->degree->name ?? 'Not assigned' }}</p>
                <p style="margin: 0;"><strong>Courses:</strong> {{ $student->courses->pluck('name')->implode(', ') ?: 'None' }}</p>
            @else
                <p class="kmp-muted" style="margin: 0;">No linked student record yet.</p>
            @endif
        </section>
    </div>

    <section class="kmp-card">
        <div class="kmp-btn-row">
            <a href="{{ route('password.update.page') }}" class="kmp-btn kmp-btn-soft">Change Password Again</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="kmp-btn kmp-btn-primary">Logout</button>
            </form>
        </div>
    </section>
@endsection
