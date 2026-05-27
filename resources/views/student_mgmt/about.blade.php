@extends('layouts.app')

@section('title', 'About Student Module - '.config('app.name'))
@section('page-title', 'About the Student Module')
@section('page-subtitle', 'What this pink scaffold already includes for management workflows')

@section('content')
    <div class="kmp-grid kmp-grid-2 kmp-stagger">
        <article class="kmp-card">
            <h2 class="kmp-section-title">What You Can Do</h2>
            <ul class="kmp-list">
                <li>Create, edit, and remove student records.</li>
                <li>Attach each student to an academic degree.</li>
                <li>Browse details in a responsive table and detail view.</li>
                <li>Use shared UI components for consistent page styling.</li>
            </ul>
        </article>

        <article class="kmp-card">
            <h2 class="kmp-section-title">Design Direction</h2>
            <p class="kmp-muted">The module uses a soft pink visual system with rounded cards, gradient buttons, and readable contrast focused on a modern feminine look while staying clean for data-heavy pages.</p>
            <div class="kmp-btn-row">
                <a class="kmp-btn kmp-btn-soft" href="{{ route('students.index') }}">Open Students</a>
                <a class="kmp-btn kmp-btn-soft" href="{{ route('degrees.index') }}">Open Degrees</a>
            </div>
        </article>
    </div>
@endsection
