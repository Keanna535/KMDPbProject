@extends('layouts.app')

@section('title', 'Degree Details - '.config('app.name'))
@section('page-title', 'Degree Details')
@section('page-subtitle', 'Review this degree record and linked usage')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title" style="font-size: 1.45rem;">{{ $degree->name }}</h2>
        <p class="kmp-muted" style="margin-top: 0.35rem;">Linked students: <span class="kmp-badge">{{ $degree->students_count ?? 0 }}</span></p>

        <div class="kmp-grid kmp-grid-2" style="margin-top: 0.9rem;">
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Created At</p>
                <p style="margin: 0;">{{ $degree->created_at?->format('M d, Y h:i A') }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Last Updated</p>
                <p style="margin: 0;">{{ $degree->updated_at?->format('M d, Y h:i A') }}</p>
            </article>
        </div>
    </section>

    <div class="kmp-btn-row">
        <a class="kmp-btn kmp-btn-primary" href="{{ route('degrees.edit', $degree->id) }}">Edit Degree</a>
        <a class="kmp-btn kmp-btn-soft" href="{{ route('degrees.index') }}">Back to List</a>
        <form action="{{ route('degrees.destroy', $degree->id) }}" method="POST" onsubmit="return confirm('Delete this degree?');">
            @csrf
            @method('DELETE')
            <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
