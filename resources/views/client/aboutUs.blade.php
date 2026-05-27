@extends('layouts.app')

@section('title', 'About Us - '.config('app.name'))
@section('page-title', 'About This Client Module')
@section('page-subtitle', 'What this scaffold provides for client-facing pages')

@section('content')
    <div class="kmp-grid kmp-grid-2 kmp-stagger">
        <article class="kmp-card kmp-hero">
            <h2 class="kmp-section-title">Vision</h2>
            <p class="kmp-muted">Build approachable student systems that feel warm, polished, and practical for everyday use.</p>
        </article>

        <article class="kmp-card">
            <h2 class="kmp-section-title">Core Features</h2>
            <ul class="kmp-list">
                <li>Dashboard with quick activity overview</li>
                <li>Greetings page with dynamic variable display</li>
                <li>Profile module with reusable detail cards</li>
                <li>Shared pink UI components across all pages</li>
            </ul>
        </article>
    </div>
@endsection
