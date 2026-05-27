@extends('layouts.app')

@section('title', 'Client Greetings - '.config('app.name'))
@section('page-title', 'Greetings')
@section('page-subtitle', 'Sample client variables and student list presentation')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title">Hello, {{ $client['name'] ?? 'Guest Client' }}!</h2>
        <p class="kmp-muted" style="margin-bottom: 0.7rem;">Address: {{ $client['address'] ?? 'N/A' }} | Sex: {{ $client['sex'] ?? 'N/A' }}</p>
        <p style="margin: 0;">Current spotlight grade: <span class="kmp-badge">{{ $grade ?? 0 }}</span></p>
    </section>

    <section class="kmp-card" style="margin-bottom: 1rem;">
        <h2 class="kmp-section-title">Students in Context</h2>
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Sex</th>
                        <th>Address</th>
                        <th>Grade</th>
                        <th>Age</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students ?? [] as $student)
                        <tr>
                            <td>{{ $student['name'] }}</td>
                            <td>{{ $student['sex'] }}</td>
                            <td>{{ $student['address'] }}</td>
                            <td>{{ $student['grade'] }}</td>
                            <td>{{ $student['age'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="kmp-card">
        @if (($grade ?? 0) >= 75)
            <p style="margin: 0;">Result: <strong>Passed</strong> - excellent momentum for the next term.</p>
        @else
            <p style="margin: 0;">Result: <strong>Needs Improvement</strong> - schedule coaching and reassessment.</p>
        @endif
    </section>
@endsection
