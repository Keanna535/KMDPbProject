@extends('layouts.app')

@section('title', 'PSU Welcome - '.config('app.name'))
@section('page-title', 'PSU Welcome Page')
@section('page-subtitle', 'Dynamic route sample from utility pages')

@section('content')
    <section class="kmp-card">
        <h2 class="kmp-section-title">Hello {{ $author }}!</h2>
        <p class="kmp-muted">You are viewing the <strong>{{ $systemName }}</strong> utility route inside the Keanna Michaela Perida scaffold.</p>
    </section>
@endsection
