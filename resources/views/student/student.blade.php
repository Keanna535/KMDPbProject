@extends('layouts.app')

@section('title', 'Student Route - '.config('app.name'))
@section('page-title', 'Student Utility Route')
@section('page-subtitle', 'Dynamic route parameters for name and course')

@section('content')
    <section class="kmp-card" style="max-width: 720px;">
        <h2 class="kmp-section-title">{{ $name }}</h2>
        <p class="kmp-muted" style="margin-bottom: 0.7rem;">Course: {{ $course }}</p>
        <p style="margin: 0;">Date generated: {{ $date }}</p>
    </section>
@endsection
