@extends('layouts.app')

@section('title', 'Profile Details - '.config('app.name'))
@section('page-title', 'Profile Details')
@section('page-subtitle', 'Review this profile record')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title" style="font-size: 1.45rem;">{{ $profile->user?->name ?? 'Unassigned' }}</h2>
        <p class="kmp-muted" style="margin-top: 0.35rem;">{{ $profile->user?->email ?? 'No user email available' }}</p>
        <p style="margin-top: 0.85rem;">{{ $profile->bio ?: 'No bio provided.' }}</p>

        <div class="kmp-grid kmp-grid-2" style="margin-top: 0.9rem;">
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Created At</p>
                <p style="margin: 0;">{{ $profile->created_at?->format('M d, Y h:i A') }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.35rem;">Last Updated</p>
                <p style="margin: 0;">{{ $profile->updated_at?->format('M d, Y h:i A') }}</p>
            </article>
        </div>
    </section>

    <div class="kmp-btn-row">
        <a class="kmp-btn kmp-btn-primary" href="{{ route('profiles.edit', $profile->id) }}">Edit Profile</a>
        <a class="kmp-btn kmp-btn-soft" href="{{ route('profiles.index') }}">Back to List</a>
        <form action="{{ route('profiles.destroy', $profile->id) }}" method="POST" onsubmit="return confirm('Delete this profile?');">
            @csrf
            @method('DELETE')
            <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
        </form>
    </div>
@endsection
