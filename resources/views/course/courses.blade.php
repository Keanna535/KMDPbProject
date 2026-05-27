@extends('layouts.app')

@section('title', 'Courses - '.config('app.name'))
@section('page-title', 'Course Management')
@section('page-subtitle', 'Manage course records in the system')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.85rem; flex-wrap: wrap;">
            <p class="kmp-muted" style="margin: 0;"><strong>{{ $courses->total() }}</strong> courses found</p>
            <form method="GET" action="{{ route('courses.index') }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <input class="kmp-input" style="width: min(260px, 100%);" type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search courses">
                <button class="kmp-btn kmp-btn-soft" type="submit">Search</button>
                <a href="{{ route('courses.index') }}" class="kmp-btn kmp-btn-soft">Clear</a>
            </form>
            <a href="{{ route('courses.create') }}" class="kmp-btn kmp-btn-primary">Add Course</a>
        </div>
    </section>

    <section class="kmp-card">
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->description ?: '—' }}</td>
                            <td>{{ $course->created_at?->format('M d, Y') }}</td>
                            <td>{{ $course->updated_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="kmp-btn-row" style="margin-top: 0;">
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('courses.show', $course->id) }}">View</a>
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('courses.edit', $course->id) }}">Edit</a>
                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kmp-muted">No courses available. Add your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 0.95rem;">
            {{ $courses->links() }}
        </div>
    </section>
@endsection
