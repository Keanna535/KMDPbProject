@extends('layouts.app')

@section('title', 'Teacher Details - '.config('app.name'))
@section('page-title', 'Teacher Details')
@section('page-subtitle', 'Detailed view of this teacher record')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title" style="margin-bottom: 0.9rem;">{{ $teacher->full_name }}</h2>

        <div class="kmp-grid kmp-grid-2">
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Username</p>
                <p style="margin: 0;">{{ $teacher->userAccount->username ?? 'No account linked' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Account Email</p>
                <p style="margin: 0;">{{ $teacher->userAccount->email ?? 'No account linked' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Contact</p>
                <p style="margin: 0;">{{ $teacher->contactno }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Role</p>
                <p style="margin: 0;">{{ $teacher->userAccount->role ?? 'Not set' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Account Status</p>
                <p style="margin: 0;">{{ isset($teacher->userAccount) ? ($teacher->userAccount->is_active ? 'Active' : 'Inactive') : 'No account linked' }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Description</p>
                <p style="margin: 0;">{{ $teacher->description ?: 'No description provided.' }}</p>
            </article>
        </div>
    </section>

    <div class="kmp-btn-row">
        <a class="kmp-btn kmp-btn-primary" href="{{ route('teachers.edit', $teacher->id) }}">Edit Record</a>
        <a class="kmp-btn kmp-btn-soft" href="{{ route('teachers.index') }}">Back to List</a>
        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Delete this teacher?');">
            @csrf
            @method('DELETE')
            <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
