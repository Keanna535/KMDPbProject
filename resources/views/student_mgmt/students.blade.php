@extends('layouts.app')

@section('title', 'Students - '.config('app.name'))
@section('page-title', 'Student Management')
@section('page-subtitle', 'List and manage all student records')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.85rem; flex-wrap: wrap;">
            <p class="kmp-muted" style="margin: 0;"><strong>{{ $students->total() }}</strong> student records found</p>
            <form method="GET" action="{{ route('students.index') }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <input class="kmp-input" style="width: min(260px, 100%);" type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search students">
                <button class="kmp-btn kmp-btn-soft" type="submit">Search</button>
                <a href="{{ route('students.index') }}" class="kmp-btn kmp-btn-soft">Clear</a>
            </form>
            <a href="{{ route('students.create') }}" class="kmp-btn kmp-btn-primary">Add Student</a>
        </div>
    </section>

    <section class="kmp-card">
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Account Email</th>
                        <th>Contact</th>
                        <th>Degree</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $students->firstItem() + $loop->index }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->userAccount->email ?? 'No account linked' }}</td>
                            <td>{{ $student->contactno }}</td>
                            <td>{{ $student->degree->name ?? 'Not assigned' }}</td>
                            <td>
                                <div class="kmp-btn-row" style="margin-top: 0;">
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('students.show', $student->id) }}">View</a>
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('students.edit', $student->id) }}">Edit</a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Delete this student record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kmp-muted">No students found. Add your first student.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 0.95rem;">
            {{ $students->links() }}
        </div>
    </section>
@endsection
