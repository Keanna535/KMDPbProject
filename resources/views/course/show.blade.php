@extends('layouts.app')

@section('title', 'Course Details - '.config('app.name'))
@section('page-title', 'Course Details')
@section('page-subtitle', 'Review this course record')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title" style="font-size: 1.45rem;">{{ $course->name }}</h2>
        <p class="kmp-muted" style="margin-top: 0.35rem;">{{ $course->description ?: 'No description provided.' }}</p>

        <div class="kmp-grid kmp-grid-2" style="margin-top: 0.9rem;">
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Created At</p>
                <p style="margin: 0;">{{ $course->created_at?->format('M d, Y h:i A') }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Last Updated</p>
                <p style="margin: 0;">{{ $course->updated_at?->format('M d, Y h:i A') }}</p>
            </article>
        </div>
    </section>

    <div class="kmp-btn-row">
        <a class="kmp-btn kmp-btn-primary" href="{{ route('courses.edit', $course->id) }}">Edit Course</a>
        <a class="kmp-btn kmp-btn-soft" href="{{ route('courses.index') }}">Back to List</a>
        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Delete this course?');">
            @csrf
            @method('DELETE')
            <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
