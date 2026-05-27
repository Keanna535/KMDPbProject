@extends('layouts.app')

@section('title', 'Client Dashboard - '.config('app.name'))
@section('page-title', 'Client Dashboard')
@section('page-subtitle', 'A quick overview for client-facing summary cards and activity')

@section('content')
    @php
        $clientCount = isset($clients) ? $clients->count() : 1;
    @endphp

    <div class="kmp-grid kmp-grid-3 kmp-stagger" style="margin-bottom: 1rem;">
        <article class="kmp-card">
            <p class="kmp-muted" style="margin: 0;">Tracked Clients</p>
            <h3 class="kmp-section-title" style="font-size: 1.45rem; margin-top: 0.35rem;">{{ $clientCount }}</h3>
            <span class="kmp-badge">Updated</span>
        </article>

        <article class="kmp-card">
            <p class="kmp-muted" style="margin: 0;">Top Performer</p>
            <h3 class="kmp-section-title" style="font-size: 1.1rem; margin-top: 0.35rem;">Keanna Michaela Perida</h3>
            <span class="kmp-badge">95 average grade</span>
        </article>

        <article class="kmp-card">
            <p class="kmp-muted" style="margin: 0;">Focus Area</p>
            <h3 class="kmp-section-title" style="font-size: 1.1rem; margin-top: 0.35rem;">Student Records</h3>
            <span class="kmp-badge">Management mode</span>
        </article>
    </div>

    <section class="kmp-card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 0.8rem;">
            <h2 class="kmp-section-title" style="margin: 0;">Recent Activity</h2>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('greetings') }}">Open Greetings</a>
        </div>

        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Keanna Michaela Perida</td>
                        <td>Interface Design</td>
                        <td>95</td>
                        <td><span class="kmp-badge">Passed</span></td>
                        <td>Apr 06, 2026</td>
                    </tr>
                    <tr>
                        <td>Alexia Cayabyab</td>
                        <td>Database Systems</td>
                        <td>88</td>
                        <td><span class="kmp-badge">Passed</span></td>
                        <td>Apr 05, 2026</td>
                    </tr>
                    <tr>
                        <td>Adrian Cabic</td>
                        <td>Programming Logic</td>
                        <td>74</td>
                        <td><span class="kmp-badge">Watchlist</span></td>
                        <td>Apr 04, 2026</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
