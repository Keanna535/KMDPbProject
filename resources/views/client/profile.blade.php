@extends('layouts.app')

@section('title', 'Client Profile - '.config('app.name'))
@section('page-title', 'Profile')
@section('page-subtitle', 'Client profile summary and personal info card')

@section('content')
    @php
        $profileName = data_get($client ?? null, 'name', 'Keanna Michaela Perida');
        $profileSex = data_get($client ?? null, 'sex', 'Female');
        $profileAddress = data_get($client ?? null, 'address', 'Pangasinan, Philippines');
        $profileGrade = data_get($client ?? null, 'grade', 95);
    @endphp

    <section class="kmp-card" style="max-width: 760px; margin-inline: auto;">
        <h2 class="kmp-section-title" style="font-size: 1.4rem;">{{ $profileName }}</h2>
        <p class="kmp-muted">A pink-themed profile card for the public scaffold flow.</p>

        <div class="kmp-grid kmp-grid-2" style="margin-top: 1rem;">
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.3rem;">Sex</p>
                <p style="margin: 0;">{{ $profileSex }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.3rem;">Address</p>
                <p style="margin: 0;">{{ $profileAddress }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.3rem;">Overall Grade</p>
                <p style="margin: 0;">{{ $profileGrade }}</p>
            </article>
            <article class="kmp-card" style="padding: 0.8rem;">
                <p class="kmp-muted" style="margin: 0 0 0.3rem;">Status</p>
                <p style="margin: 0;">Active</p>
            </article>
        </div>

        <div class="kmp-btn-row">
            <a class="kmp-btn kmp-btn-primary" href="{{ route('dashboard') }}">Back to Dashboard</a>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('greetings') }}">Open Greetings</a>
        </div>
    </section>
@endsection
