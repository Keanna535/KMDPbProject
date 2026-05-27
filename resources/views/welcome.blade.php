@extends('layouts.app')

@section('title', config('app.name').' - Pink Scaffold')
@section('page-title', 'Keanna Michaela Perida')


@section('content')
    <div class="kmp-grid kmp-grid-2 kmp-stagger" style="margin-bottom: 1rem;">
        <section class="kmp-card kmp-hero">
            <h2 class="kmp-section-title" style="font-size: 1.35rem;">Welcome to Girl Mode</h2>
            <p class="kmp-muted">This scaffold includes student management, degree CRUD, client dashboards, and utility pages with consistent pink UI components. Authentication flow is intentionally excluded as requested.</p>
            <div class="kmp-btn-row">
                <a class="kmp-btn kmp-btn-primary" href="{{ route('studentMgmtHome') }}">Open Student Hub</a>
                <a class="kmp-btn kmp-btn-soft" href="{{ route('dashboard') }}">Open Dashboard</a>
            </div>
        </section>

        <section class="kmp-card">
            <h2 class="kmp-section-title">Quick Modules</h2>
            <ul class="kmp-list">
                <li><a href="{{ route('students.index') }}">Student Management CRUD</a></li>
                <li><a href="{{ route('degrees.index') }}">Degree Management CRUD</a></li>
                <li><a href="{{ route('greetings') }}">Client Greetings Showcase</a></li>
                <li><a href="{{ route('about') }}">About the Client Module</a></li>
                <li><a href="{{ route('mission') }}">PSU Mission and Utility Pages</a></li>
            </ul>
        </section>
    </div>

    <section class="kmp-card">
        <h2 class="kmp-section-title">Calculation Routes</h2>
        <p class="kmp-muted">These utility endpoints mirror the source scaffold and are available as direct links:</p>
        <div class="kmp-btn-row">
            <a class="kmp-btn kmp-btn-soft" href="{{ route('calculate.add') }}">Add</a>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('calculate.subtract') }}">Subtract</a>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('calculate.multiply') }}">Multiply</a>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('calculate.divide') }}">Divide</a>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('calculate.modulo') }}">Modulo</a>
        </div>
    </section>
@endsection
