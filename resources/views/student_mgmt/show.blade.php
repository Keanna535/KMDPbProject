@extends('layouts.app')

@section('title', 'Student Details - '.config('app.name'))
@section('page-title', 'Student Details')
@section('page-subtitle', 'Detailed view of this student record')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title" style="margin-bottom: 0.9rem;">{{ $student->full_name }}</h2>

        <div class="kmp-grid kmp-grid-2">
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Username</p>
                <p style="margin: 0;">{{ $student->userAccount->username ?? 'No account linked' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Account Email</p>
                <p style="margin: 0;">{{ $student->userAccount->email ?? 'No account linked' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Contact</p>
                <p style="margin: 0;">{{ $student->contactno }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Role</p>
                <p style="margin: 0;">{{ $student->userAccount->role ?? 'Not set' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Account Status</p>
                <p style="margin: 0;">{{ isset($student->userAccount) ? ($student->userAccount->is_active ? 'Active' : 'Inactive') : 'No account linked' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Degree</p>
                <p style="margin: 0;">{{ $student->degree->name ?? 'Not assigned' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Courses</p>
                <p style="margin: 0;">
                    {{ $student->courses->pluck('name')->join(', ') ?: 'No courses assigned.' }}
                </p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Description</p>
                <p style="margin: 0;">{{ $student->description ?: 'No description provided.' }}</p>
            </article>
        </div>
    </section>

    <div class="kmp-btn-row">
        <a class="kmp-btn kmp-btn-primary" href="{{ route('students.edit', $student->id) }}">Edit Record</a>
        <a class="kmp-btn kmp-btn-soft" href="{{ route('students.index') }}">Back to List</a>
        <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Delete this student?');">
            @csrf
            @method('DELETE')
            <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
