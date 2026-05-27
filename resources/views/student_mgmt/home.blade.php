@extends('layouts.app')

@section('title', 'Student Hub - '.config('app.name'))
@section('page-title', 'Student Management Hub')
@section('page-subtitle', 'Overview of records, degrees, and latest activity')

@section('content')
    <div class="kmp-grid kmp-grid-3 kmp-stagger" style="margin-bottom: 1rem;">
        <article class="kmp-card">
            <p class="kmp-muted" style="margin: 0;">Total Students</p>
            <h3 class="kmp-section-title" style="font-size: 1.5rem; margin-top: 0.35rem;">{{ $studentCount ?? 0 }}</h3>
            <span class="kmp-badge">Active records</span>
        </article>

        <article class="kmp-card">
            <p class="kmp-muted" style="margin: 0;">Total Degrees</p>
            <h3 class="kmp-section-title" style="font-size: 1.5rem; margin-top: 0.35rem;">{{ $degreeCount ?? 0 }}</h3>
            <span class="kmp-badge">Academic tracks</span>
        </article>

        <article class="kmp-card">
            <p class="kmp-muted" style="margin: 0;">Quick Actions</p>
            <div class="kmp-btn-row" style="margin-top: 0.65rem;">
                <a class="kmp-btn kmp-btn-primary" href="{{ route('students.create') }}">Add Student</a>
                <a class="kmp-btn kmp-btn-soft" href="{{ route('degrees.create') }}">Add Degree</a>
            </div>
        </article>
    </div>

    <section class="kmp-card">
        <div style="display: flex; justify-content: space-between; gap: 0.75rem; align-items: center; flex-wrap: wrap; margin-bottom: 0.85rem;">
            <h2 class="kmp-section-title" style="margin: 0;">Recent Students</h2>
            <a class="kmp-btn kmp-btn-soft" href="{{ route('students.index') }}">View All</a>
        </div>

        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Account Email</th>
                        <th>Degree</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentStudents ?? [] as $student)
                        <tr>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->userAccount->email ?? 'No account linked' }}</td>
                            <td>{{ $student->degree->name ?? 'Not assigned' }}</td>
                            <td>{{ $student->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="kmp-muted">No recent students yet. Start by creating one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
