@extends('layouts.app')

@section('title', 'Student Dashboard - '.config('app.name'))
@section('page-title', 'Student Dashboard')
@section('page-subtitle', 'Separate student dashboard after password update')

@section('content')
    @if (session('status'))
        <div class="kmp-card" style="margin-bottom: 1rem;">
            <p style="margin: 0; color: #166534;">{{ session('status') }}</p>
        </div>
    @endif

    <div class="kmp-grid kmp-grid-2">
        <section class="kmp-card">
            <h2 class="kmp-section-title">Student Information</h2>
            <p><strong>Name:</strong> {{ $student->full_name }}</p>
            <p><strong>Contact:</strong> {{ $student->contactno }}</p>
            <p><strong>Degree:</strong> {{ $student->degree?->name ?? 'Not assigned' }}</p>
            <p><strong>Email:</strong> {{ $student->userAccount?->email ?? 'N/A' }}</p>
        </section>

        <section class="kmp-card">
            <h2 class="kmp-section-title">Courses</h2>
            @if ($student->courses->isEmpty())
                <p class="kmp-muted">No courses assigned yet.</p>
            @else
                <ul class="kmp-list">
                    @foreach ($student->courses as $course)
                        <li>{{ $course->name }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="kmp-btn-row" style="margin-top: 1rem;">
                <a href="{{ route('password.update.page') }}" class="kmp-btn kmp-btn-soft">Update Password Again</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="kmp-btn kmp-btn-primary">Logout</button>
                </form>
            </div>
        </section>
    </div>
@endsection
